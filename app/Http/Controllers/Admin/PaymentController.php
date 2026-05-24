<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\Student;
use App\Services\PaymentService;
use App\Services\ReceiptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller: Pembayaran (PaymentController)
 *
 * Mengelola input transaksi pembayaran, daftar pembayaran,
 * cetak kwitansi, dan verifikasi pembayaran.
 */
class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
        protected ReceiptService $receiptService,
    ) {}

    // =========================================================================
    // INDEX
    // =========================================================================

    /**
     * Tampilkan daftar riwayat pembayaran.
     */
    public function index(Request $request): View
    {
        $institutionId = current_institution_id();

        $query = Payment::forInstitution($institutionId)
                        ->with(['student.class', 'bill.paymentType', 'processor'])
                        ->orderByDesc('payment_date');

        // Filter tanggal
        if ($dari = $request->get('dari')) {
            $query->whereDate('payment_date', '>=', $dari);
        }
        if ($sampai = $request->get('sampai')) {
            $query->whereDate('payment_date', '<=', $sampai);
        }

        // Filter metode
        if ($method = $request->get('metode')) {
            $query->where('payment_method', $method);
        }

        // Search
        if ($cari = $request->get('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('payment_number', 'ilike', "%{$cari}%")
                  ->orWhereHas('student', fn($sq) => $sq->where('name', 'ilike', "%{$cari}%")
                                                         ->orWhere('nis', 'ilike', "%{$cari}%"));
            });
        }

        // Siswa tertentu (dari halaman show siswa)
        if ($siswaId = $request->get('siswa_id')) {
            $query->where('student_id', (int)$siswaId);
        }

        $payments = $query->paginate(25)->withQueryString();

        // Statistik hari ini
        $today   = now()->toDateString();
        $statsHari = [
            'total'     => Payment::forInstitution($institutionId)->whereDate('payment_date', $today)->count(),
            'jumlah'    => Payment::forInstitution($institutionId)->whereDate('payment_date', $today)->sum('amount_paid'),
            'tunai'     => Payment::forInstitution($institutionId)->whereDate('payment_date', $today)->where('payment_method', 'tunai')->sum('amount_paid'),
            'transfer'  => Payment::forInstitution($institutionId)->whereDate('payment_date', $today)->whereIn('payment_method', ['transfer', 'qris'])->sum('amount_paid'),
        ];

        return view('admin.payments.index', compact('payments', 'statsHari'));
    }

    // =========================================================================
    // CREATE & STORE
    // =========================================================================

    /**
     * Tampilkan form input pembayaran baru.
     * Bisa langsung dipilih tagihan via ?tagihan_id=X
     */
    public function create(Request $request): View
    {
        $institutionId = current_institution_id();

        // Jika langsung dari detail tagihan, pre-select tagihan
        $selectedBill    = null;
        $selectedStudent = null;

        if ($tagihanId = $request->get('tagihan_id')) {
            $selectedBill = Bill::forInstitution($institutionId)
                                ->with(['student.class', 'paymentType', 'payments'])
                                ->findOrFail($tagihanId);
            $selectedStudent = $selectedBill->student;
        }

        return view('admin.payments.create', compact('selectedBill', 'selectedStudent'));
    }

    /**
     * AJAX: Cari siswa berdasarkan nama/NIS (untuk autocomplete).
     */
    public function searchStudent(Request $request): JsonResponse
    {
        $keyword = $request->get('q', '');
        if (strlen($keyword) < 2) {
            return response()->json([]);
        }

        $students = Student::forInstitution(current_institution_id())
                           ->active()
                           ->where(function ($q) use ($keyword) {
                               $q->where('name', 'ilike', "%{$keyword}%")
                                 ->orWhere('nis', 'ilike', "%{$keyword}%")
                                 ->orWhere('nisn', 'ilike', "%{$keyword}%");
                           })
                           ->with('class')
                           ->limit(10)
                           ->get(['id', 'name', 'nis', 'class_id', 'photo_path'])
                           ->map(fn($s) => [
                               'id'    => $s->id,
                               'name'  => $s->name,
                               'nis'   => $s->nis,
                               'kelas' => $s->class?->name ?? '-',
                               'photo' => $s->photo_path ? asset('storage/' . $s->photo_path) : null,
                           ]);

        return response()->json($students);
    }

    /**
     * AJAX: Ambil daftar tagihan aktif siswa.
     */
    public function getStudentBills(Request $request, int $studentId): JsonResponse
    {
        $institutionId = current_institution_id();

        // Validasi siswa milik lembaga ini
        $student = Student::forInstitution($institutionId)->findOrFail($studentId);

        $bills = Bill::forInstitution($institutionId)
                     ->where('student_id', $studentId)
                     ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                     ->with(['paymentType', 'payments'])
                     ->orderByDesc('year')
                     ->orderByDesc('month')
                     ->get()
                     ->map(fn($b) => [
                         'id'              => $b->id,
                         'description'     => $b->description ?? ($b->paymentType?->name . ' ' . ($b->month ? $b->month_name . ' ' . $b->year : $b->year)),
                         'payment_type'    => $b->paymentType?->name,
                         'periode'         => $b->month ? $b->month_name . ' ' . $b->year : 'Tahun ' . $b->year,
                         'total_amount'    => (float) $b->total_amount,
                         'formatted_total' => $b->formatted_total,
                         'remaining'       => (float) $b->remaining_amount,
                         'formatted_remaining' => 'Rp ' . number_format($b->remaining_amount, 0, ',', '.'),
                         'status'          => $b->status,
                         'status_label'    => $b->status_label,
                         'due_date'        => $b->due_date?->format('d/m/Y'),
                         'is_overdue'      => $b->due_date && now() > $b->due_date && $b->status !== 'lunas',
                     ]);

        return response()->json([
            'student' => [
                'id'    => $student->id,
                'name'  => $student->name,
                'nis'   => $student->nis,
                'kelas' => $student->class?->name,
            ],
            'bills' => $bills,
        ]);
    }

    /**
     * Simpan transaksi pembayaran baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bill_id'          => ['required', 'integer'],
            'amount_paid'      => ['required', 'numeric', 'min:1000'],
            'payment_method'   => ['required', Rule::in(['tunai', 'transfer', 'qris', 'kartu_debit', 'kartu_kredit', 'lainnya'])],
            'payment_date'     => ['required', 'date', 'before_or_equal:today'],
            'reference_number' => ['nullable', 'string', 'max:50'],
            'bank_name'        => ['nullable', 'string', 'max:50'],
            'proof_file'       => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ], [
            'bill_id.required'        => 'Tagihan wajib dipilih.',
            'amount_paid.required'    => 'Jumlah pembayaran wajib diisi.',
            'amount_paid.min'         => 'Jumlah pembayaran minimal Rp 1.000.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_date.required'   => 'Tanggal pembayaran wajib diisi.',
            'payment_date.before_or_equal' => 'Tanggal pembayaran tidak boleh di masa depan.',
            'proof_file.mimes'        => 'Bukti bayar harus berformat JPG, PNG, atau PDF.',
            'proof_file.max'          => 'Ukuran file bukti maksimal 2 MB.',
        ]);

        $institutionId = current_institution_id();

        // Validasi tagihan milik lembaga ini
        $bill = Bill::forInstitution($institutionId)->findOrFail($validated['bill_id']);

        if ($bill->status === 'lunas' || $bill->status === 'dibatalkan') {
            return back()->withInput()->with('error', 'Tagihan ini sudah lunas atau dibatalkan.');
        }

        // Handle upload bukti bayar
        if ($request->hasFile('proof_file')) {
            $path = $request->file('proof_file')->store(
                'bukti-bayar/' . $institutionId . '/' . date('Y/m'),
                'public'
            );
            $validated['receipt_path'] = $path;
        }

        try {
            $payment = $this->paymentService->catatPembayaran($validated);

            return redirect()
                ->route('admin.pembayaran.kwitansi', $payment->id)
                ->with('success', "Pembayaran berhasil dicatat. Nomor Kwitansi: {$payment->payment_number}");

        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
        }
    }

    // =========================================================================
    // SHOW & KWITANSI
    // =========================================================================

    /**
     * Tampilkan detail pembayaran.
     */
    public function show(int $id): View
    {
        $payment = Payment::forInstitution(current_institution_id())
                          ->with(['bill.paymentType', 'bill.schoolYear', 'student.class', 'institution', 'processor'])
                          ->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Tampilkan halaman kwitansi (preview + opsi download).
     */
    public function kwitansi(int $id): View
    {
        $payment = Payment::forInstitution(current_institution_id())
                          ->with(['bill.paymentType', 'bill.schoolYear', 'student.class', 'institution', 'processor'])
                          ->findOrFail($id);

        $template = $this->receiptService->getTemplate($payment->institution_id);

        return view('admin.payments.kwitansi', compact('payment', 'template'));
    }

    /**
     * Download kwitansi sebagai PDF (DomPDF).
     */
    public function downloadKwitansi(Request $request, int $id): Response
    {
        $payment  = Payment::forInstitution(current_institution_id())
                           ->with(['bill.paymentType', 'bill.schoolYear', 'student.class', 'institution', 'processor'])
                           ->findOrFail($id);

        $format   = $request->get('format', 'a4');
        $pdfBytes = $this->receiptService->generatePDF($payment, $format);
        $filename = 'kwitansi-' . $payment->payment_number . '.pdf';

        return response($pdfBytes, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Hapus (void) pembayaran — hanya jika belum diverifikasi.
     */
    public function destroy(int $id): RedirectResponse
    {
        $payment = Payment::forInstitution(current_institution_id())->findOrFail($id);

        if ($payment->is_verified) {
            return back()->with('error', 'Pembayaran yang sudah diverifikasi tidak dapat dihapus.');
        }

        $bill = $payment->bill;
        $payment->delete();

        // Recalculate status tagihan
        if ($bill) {
            $this->paymentService->updateBillStatus($bill);
        }

        return redirect()->route('admin.pembayaran.index')
                         ->with('success', "Pembayaran #{$payment->payment_number} berhasil dibatalkan.");
    }

    /**
     * Export pembayaran ke Excel.
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PaymentExport(
                current_institution_id(),
                $request->get('dari'),
                $request->get('sampai'),
                $request->get('metode'),
            ),
            'rekap-pembayaran-' . date('Ymd') . '.xlsx'
        );
    }
}
