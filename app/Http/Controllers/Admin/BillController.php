<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\PaymentType;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Services\BillService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller: Tagihan (BillController)
 *
 * Mengelola daftar tagihan, generate massal, dan detail tagihan.
 * Generate massal menggunakan wizard 3 langkah (session-based).
 */
class BillController extends Controller
{
    public function __construct(
        protected BillService $billService
    ) {}

    // =========================================================================
    // INDEX
    // =========================================================================

    /**
     * Tampilkan daftar tagihan dengan filter lengkap.
     */
    public function index(Request $request): View
    {
        $institutionId = current_institution_id();

        $query = Bill::forInstitution($institutionId)
                     ->with(['student', 'student.class', 'paymentType'])
                     ->withSum('payments', 'amount_paid');

        // Filter status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        // Filter kelas
        if ($kelasId = $request->get('kelas_id')) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $kelasId));
        }

        // Filter jenis pembayaran
        if ($jenisId = $request->get('jenis_id')) {
            $query->where('payment_type_id', $jenisId);
        }

        // Filter periode (bulan & tahun)
        if ($bulan = $request->get('bulan')) {
            $query->where('month', (int)$bulan);
        }
        if ($tahun = $request->get('tahun')) {
            $query->where('year', (int)$tahun);
        }

        // Siswa tertentu
        if ($siswaId = $request->get('siswa_id')) {
            $query->where('student_id', (int)$siswaId);
        }

        // Search nama siswa atau nomor tagihan
        if ($cari = $request->get('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('bill_number', 'ilike', "%{$cari}%")
                  ->orWhereHas('student', fn($sq) => $sq->where('name', 'ilike', "%{$cari}%")
                                                         ->orWhere('nis', 'ilike', "%{$cari}%"));
            });
        }

        // Sort
        $query->orderByDesc('created_at');

        $bills = $query->paginate(25)->withQueryString();

        // Data untuk filter dropdown
        $kelasList  = SchoolClass::forInstitution($institutionId)->active()->orderBy('grade')->orderBy('name')->get();
        $jenisList  = PaymentType::forInstitution($institutionId)->active()->ordered()->get();

        // Statistik ringkas
        $stats = [
            'total'       => Bill::forInstitution($institutionId)->count(),
            'belum_bayar' => Bill::forInstitution($institutionId)->where('status', Bill::STATUS_BELUM_BAYAR)->count(),
            'sebagian'    => Bill::forInstitution($institutionId)->where('status', Bill::STATUS_SEBAGIAN)->count(),
            'lunas'       => Bill::forInstitution($institutionId)->where('status', Bill::STATUS_LUNAS)->count(),
            'terlambat'   => Bill::forInstitution($institutionId)->where('status', Bill::STATUS_LEWAT_JATUH_TEMPO)->count(),
        ];

        $totalTunggakan = Bill::forInstitution($institutionId)
                              ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                              ->sum('total_amount');

        return view('admin.bills.index', compact(
            'bills', 'kelasList', 'jenisList', 'stats', 'totalTunggakan'
        ));
    }

    // =========================================================================
    // SHOW
    // =========================================================================

    /**
     * Tampilkan detail satu tagihan.
     */
    public function show(int $id): View
    {
        $institutionId = current_institution_id();

        $bill = Bill::forInstitution($institutionId)
                    ->with([
                        'student.class.schoolYear',
                        'paymentType',
                        'schoolYear',
                        'payments',
                    ])
                    ->findOrFail($id);

        return view('admin.bills.show', compact('bill'));
    }

    // =========================================================================
    // GENERATE MASSAL (Wizard 3 Langkah)
    // =========================================================================

    /**
     * Langkah 1 & 2: Tampilkan form generate massal (wizard).
     */
    public function generate(Request $request): View
    {
        $institutionId = current_institution_id();

        $kelasList  = SchoolClass::forInstitution($institutionId)->active()
                                  ->withCount(['students' => fn($q) => $q->active()])
                                  ->orderBy('grade')->orderBy('name')
                                  ->get();

        $jenisList  = PaymentType::forInstitution($institutionId)->active()->ordered()->get();

        $tahunAktif = SchoolYear::forInstitution($institutionId)
                                ->where('is_active', true)
                                ->first();

        return view('admin.bills.generate', compact('kelasList', 'jenisList', 'tahunAktif'));
    }

    /**
     * Langkah 2: AJAX — Ambil preview daftar siswa yang akan digenerate.
     * Mengembalikan JSON dengan daftar siswa dan info apakah sudah ada tagihannya.
     */
    public function previewGenerate(Request $request): JsonResponse
    {
        $request->validate([
            'kelas_ids'       => ['required', 'array', 'min:1'],
            'payment_type_id' => ['required', 'integer'],
            'month'           => ['nullable', 'integer', 'min:1', 'max:12'],
            'year'            => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $institutionId = current_institution_id();
        $kelasIds      = $request->input('kelas_ids');
        $payTypeId     = (int) $request->input('payment_type_id');
        $month         = $request->input('month') ? (int)$request->input('month') : null;
        $year          = (int) $request->input('year');

        // Validasi payment type milik lembaga ini
        $paymentType = PaymentType::forInstitution($institutionId)->findOrFail($payTypeId);

        // Ambil siswa aktif di kelas yang dipilih
        $students = Student::forInstitution($institutionId)
                           ->active()
                           ->whereIn('class_id', $kelasIds)
                           ->with('class')
                           ->orderBy('name')
                           ->get();

        // Cek mana yang sudah ada tagihannya
        $existingBills = Bill::where('payment_type_id', $payTypeId)
                             ->whereIn('student_id', $students->pluck('id'))
                             ->where('year', $year)
                             ->when($month, fn($q) => $q->where('month', $month))
                             ->whereNotIn('status', ['dibatalkan'])
                             ->whereNull('deleted_at')
                             ->pluck('student_id')
                             ->toArray();

        $preview = $students->map(fn($s) => [
            'id'        => $s->id,
            'nis'       => $s->nis,
            'nama'      => $s->name,
            'kelas'     => $s->class?->name ?? '—',
            'sudah_ada' => in_array($s->id, $existingBills),
        ]);

        $jumlahBaru     = $preview->where('sudah_ada', false)->count();
        $jumlahDilewati = $preview->where('sudah_ada', true)->count();

        return response()->json([
            'success'         => true,
            'students'        => $preview->values(),
            'jumlah_baru'     => $jumlahBaru,
            'jumlah_dilewati' => $jumlahDilewati,
            'payment_type'    => [
                'name'   => $paymentType->name,
                'amount' => $paymentType->formatted_amount,
            ],
        ]);
    }

    /**
     * Langkah 3: Eksekusi generate tagihan massal.
     */
    public function storeGenerate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_type_id' => ['required', 'integer'],
            'student_ids'     => ['required', 'array', 'min:1'],
            'student_ids.*'   => ['integer'],
            'month'           => ['nullable', 'integer', 'min:1', 'max:12'],
            'year'            => ['required', 'integer', 'min:2000', 'max:2100'],
            'due_date'        => ['required', 'date'],
            'custom_amount'   => ['nullable', 'numeric', 'min:0'],
        ], [
            'payment_type_id.required' => 'Jenis pembayaran wajib dipilih.',
            'student_ids.required'     => 'Pilih minimal satu siswa.',
            'year.required'            => 'Tahun wajib diisi.',
            'due_date.required'        => 'Tanggal jatuh tempo wajib diisi.',
        ]);

        $institutionId = current_institution_id();
        $paymentType   = PaymentType::forInstitution($institutionId)
                                    ->findOrFail($validated['payment_type_id']);

        $result = $this->billService->generateBulk(
            studentIds:   $validated['student_ids'],
            paymentType:  $paymentType,
            month:        $validated['month'] ? (int)$validated['month'] : null,
            year:         (int) $validated['year'],
            dueDate:      $validated['due_date'],
            customAmount: $validated['custom_amount'] ? (float)$validated['custom_amount'] : null
        );

        $pesan = "<strong>{$result['berhasil']}</strong> tagihan berhasil dibuat";
        if ($result['dilewati'] > 0) {
            $pesan .= ", <strong>{$result['dilewati']}</strong> dilewati (sudah ada)";
        }

        return redirect()
            ->route('admin.tagihan.index')
            ->with('success', $pesan . '.');
    }

    // =========================================================================
    // AKSI LAIN
    // =========================================================================

    /**
     * Batalkan tagihan (jika belum ada pembayaran).
     */
    public function destroy(int $id): RedirectResponse
    {
        $institutionId = current_institution_id();
        $bill          = Bill::forInstitution($institutionId)->findOrFail($id);

        try {
            $this->billService->cancelBill($bill);
            return back()->with('success', "Tagihan #{$bill->bill_number} berhasil dibatalkan.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Export tagihan ke Excel (delegasi ke BillExport).
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $institutionId = current_institution_id();

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\BillExport(
                $institutionId,
                $request->get('status'),
                $request->get('kelas_id') ? (int) $request->get('kelas_id') : null,
                $request->get('jenis_id') ? (int) $request->get('jenis_id') : null,
                $request->get('bulan')    ? (int) $request->get('bulan')    : null,
                $request->get('tahun')    ? (int) $request->get('tahun')    : null,
            ),
            'data-tagihan-' . date('Ymd') . '.xlsx'
        );
    }
}
