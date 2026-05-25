<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\SchoolClass;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Controller: Laporan Keuangan (ReportController)
 *
 * Mengelola empat jenis laporan:
 * 1. Ringkasan/Dashboard   — grafik tahunan + status tagihan
 * 2. Laporan Harian        — transaksi per hari
 * 3. Laporan Bulanan       — ringkasan sebulan + chart harian
 * 4. Tunggakan             — tagihan belum/terlambat bayar
 * 5. Rekap Pemasukan       — rentang tanggal bebas + export
 */
class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    // =========================================================================
    // INDEX — Dashboard Laporan
    // =========================================================================

    /**
     * Halaman ringkasan laporan dengan grafik Chart.js.
     */
    public function index(Request $request): View
    {
        $institutionId = current_institution_id();
        $tahun         = (int) $request->get('tahun', date('Y'));

        // Data grafik
        $chartBulanan = $this->reportService->getMonthlyChartData($institutionId, $tahun);
        $chartStatus  = $this->reportService->getBillStatusChartData($institutionId);

        // Ringkasan bulan ini
        $bulanIni = $this->reportService->getMonthlySummary($institutionId, (int)date('m'), $tahun);

        // Total tunggakan keseluruhan
        $totalTunggakan = Bill::forInstitution($institutionId)
                              ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                              ->sum('total_amount');

        $totalTunggakanCount = Bill::forInstitution($institutionId)
                                   ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                                   ->count();

        // Tahun tersedia untuk filter
        $tahunList = range((int)date('Y'), 2020);

        return view('admin.reports.index', compact(
            'chartBulanan', 'chartStatus', 'bulanIni',
            'totalTunggakan', 'totalTunggakanCount',
            'tahun', 'tahunList'
        ));
    }

    // =========================================================================
    // LAPORAN HARIAN
    // =========================================================================

    public function harian(Request $request): View
    {
        $institutionId = current_institution_id();
        $tanggal       = Carbon::parse($request->get('tanggal', today()->toDateString()));

        $summary = $this->reportService->getDailySummary($institutionId, $tanggal);

        // Navigasi hari
        $kemarin = $tanggal->copy()->subDay()->toDateString();
        $besok   = $tanggal->copy()->addDay()->toDateString();
        $isToday = $tanggal->isToday();

        return view('admin.reports.harian', compact('summary', 'tanggal', 'kemarin', 'besok', 'isToday'));
    }

    /**
     * Export PDF laporan harian.
     */
    public function harianPdf(Request $request): Response
    {
        $institutionId = current_institution_id();
        $tanggal       = Carbon::parse($request->get('tanggal', today()));
        $summary       = $this->reportService->getDailySummary($institutionId, $tanggal);
        $institution   = current_institution();

        $pdf = Pdf::loadView('reports.pdf.harian', compact('summary', 'institution'))
                   ->setPaper('a4', 'portrait');

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="laporan-harian-' . $tanggal->format('Ymd') . '.pdf"',
        ]);
    }

    // =========================================================================
    // LAPORAN BULANAN
    // =========================================================================

    public function bulanan(Request $request): View
    {
        $institutionId = current_institution_id();
        $bulan         = (int) $request->get('bulan', date('m'));
        $tahun         = (int) $request->get('tahun', date('Y'));

        $summary    = $this->reportService->getMonthlySummary($institutionId, $bulan, $tahun);
        $payments   = Payment::forInstitution($institutionId)
                              ->whereMonth('payment_date', $bulan)
                              ->whereYear('payment_date', $tahun)
                              ->with(['student.class', 'bill.paymentType', 'processor'])
                              ->orderBy('payment_date')
                              ->paginate(30)
                              ->withQueryString();

        $tahunList = range((int)date('Y'), 2020);

        return view('admin.reports.bulanan', compact('summary', 'payments', 'bulan', 'tahun', 'tahunList'));
    }

    /**
     * Export PDF laporan bulanan.
     */
    public function bulananPdf(Request $request): Response
    {
        $institutionId = current_institution_id();
        $bulan         = (int) $request->get('bulan', date('m'));
        $tahun         = (int) $request->get('tahun', date('Y'));

        $summary     = $this->reportService->getMonthlySummary($institutionId, $bulan, $tahun);
        $payments    = Payment::forInstitution($institutionId)
                               ->whereMonth('payment_date', $bulan)
                               ->whereYear('payment_date', $tahun)
                               ->with(['student.class', 'bill.paymentType', 'processor'])
                               ->orderBy('payment_date')
                               ->get();
        $institution = current_institution();

        $pdf = Pdf::loadView('reports.pdf.bulanan', compact('summary', 'payments', 'institution'))
                   ->setPaper('a4', 'landscape');

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="laporan-bulanan-' . $bulan . '-' . $tahun . '.pdf"',
        ]);
    }

    /**
     * Export Excel laporan bulanan.
     */
    public function bulananExcel(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PaymentsExport(
                current_institution_id(),
                Carbon::create($request->get('tahun', date('Y')), $request->get('bulan', date('m')), 1)->startOfMonth()->toDateString(),
                Carbon::create($request->get('tahun', date('Y')), $request->get('bulan', date('m')), 1)->endOfMonth()->toDateString(),
            ),
            'laporan-bulanan-' . $request->get('bulan', date('m')) . '-' . $request->get('tahun', date('Y')) . '.xlsx'
        );
    }

    // =========================================================================
    // TUNGGAKAN
    // =========================================================================

    public function tunggakan(Request $request): View
    {
        $institutionId = current_institution_id();

        $filters = $request->only(['kelas_id', 'payment_type_id', 'month', 'year', 'status']);

        $tagihan   = $this->reportService->getReceivables($institutionId, $filters);
        $perKelas  = $this->reportService->getReceivablesByClass($institutionId, $filters);

        $kelasList = SchoolClass::forInstitution($institutionId)->active()->orderBy('name')->get();
        $jenisList = PaymentType::forInstitution($institutionId)->active()->get();

        $totalTunggakan = $tagihan->sum(function ($b) {
            $paid = (float)($b->payments_sum_amount_paid ?? 0);
            return max(0, $b->total_amount - $paid);
        });

        return view('admin.reports.tunggakan', compact(
            'tagihan', 'perKelas', 'kelasList', 'jenisList',
            'filters', 'totalTunggakan'
        ));
    }

    /**
     * Export PDF laporan tunggakan.
     */
    public function tunggakanPdf(Request $request): Response
    {
        $institutionId = current_institution_id();
        $filters       = $request->only(['kelas_id', 'payment_type_id', 'month', 'year', 'status']);
        $tagihan       = $this->reportService->getReceivables($institutionId, $filters);
        $institution   = current_institution();

        $totalTunggakan = $tagihan->sum(function ($b) {
            return max(0, $b->total_amount - (float)($b->payments_sum_amount_paid ?? 0));
        });

        $pdf = Pdf::loadView('reports.pdf.tunggakan', compact('tagihan', 'totalTunggakan', 'institution', 'filters'))
                   ->setPaper('a4', 'landscape');

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="laporan-tunggakan-' . date('Ymd') . '.pdf"',
        ]);
    }

    /**
     * Export Excel tunggakan.
     */
    public function tunggakanExcel(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\BillsExport(
                current_institution_id(),
                $request->only(['kelas_id', 'payment_type_id', 'month', 'year', 'status'])
            ),
            'laporan-tunggakan-' . date('Ymd') . '.xlsx'
        );
    }

    // =========================================================================
    // REKAP PEMASUKAN
    // =========================================================================

    public function rekap(Request $request): View
    {
        $institutionId = current_institution_id();

        $filters = array_merge([
            'dari'   => now()->startOfMonth()->toDateString(),
            'sampai' => now()->toDateString(),
        ], $request->only(['dari', 'sampai', 'metode']));

        $summary  = $this->reportService->getIncomeSummary($institutionId, $filters);
        $payments = Payment::forInstitution($institutionId)
                            ->whereBetween('payment_date', [
                                Carbon::parse($filters['dari'])->startOfDay(),
                                Carbon::parse($filters['sampai'])->endOfDay(),
                            ])
                            ->when($filters['metode'] ?? null, fn($q, $v) => $q->where('payment_method', $v))
                            ->with(['student.class', 'bill.paymentType', 'processor'])
                            ->orderByDesc('payment_date')
                            ->paginate(30)
                            ->withQueryString();

        return view('admin.reports.rekap', compact('summary', 'payments', 'filters'));
    }

    /**
     * Export PDF rekap pemasukan.
     */
    public function rekapPdf(Request $request): Response
    {
        $institutionId = current_institution_id();
        $filters       = array_merge([
            'dari'   => now()->startOfMonth()->toDateString(),
            'sampai' => now()->toDateString(),
        ], $request->only(['dari', 'sampai', 'metode']));

        $summary     = $this->reportService->getIncomeSummary($institutionId, $filters);
        $payments    = Payment::forInstitution($institutionId)
                               ->whereBetween('payment_date', [
                                   Carbon::parse($filters['dari'])->startOfDay(),
                                   Carbon::parse($filters['sampai'])->endOfDay(),
                               ])
                               ->when($filters['metode'] ?? null, fn($q, $v) => $q->where('payment_method', $v))
                               ->with(['student.class', 'bill.paymentType', 'processor'])
                               ->orderByDesc('payment_date')
                               ->get();
        $institution = current_institution();

        $pdf = Pdf::loadView('reports.pdf.rekap', compact('summary', 'payments', 'institution', 'filters'))
                   ->setPaper('a4', 'landscape');

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="rekap-pemasukan-' . date('Ymd') . '.pdf"',
        ]);
    }

    /**
     * Export Excel rekap pemasukan.
     */
    public function rekapExcel(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $filters = array_merge([
            'dari'   => now()->startOfMonth()->toDateString(),
            'sampai' => now()->toDateString(),
        ], $request->only(['dari', 'sampai', 'metode']));

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PaymentsExport(
                current_institution_id(),
                $filters['dari'],
                $filters['sampai'],
                $filters['metode'] ?? null
            ),
            'rekap-pemasukan-' . date('Ymd') . '.xlsx'
        );
    }
}
