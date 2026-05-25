<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

/**
 * Controller: Dashboard Admin
 *
 * Menyediakan data statistik lengkap termasuk:
 * - Kartu statistik utama (siswa, pemasukan, tunggakan, transaksi)
 * - Data grafik Chart.js (pemasukan 6 bulan, doughnut status tagihan)
 * - Tabel kilat: pembayaran terbaru + top 5 siswa tunggakan terbesar
 */
class DashboardController extends BaseAdminController
{
    public function index(): \Illuminate\View\View
    {
        $institutionId = $this->institutionId;
        $bulanIni      = (int) now()->month;
        $tahunIni      = (int) now()->year;

        // =====================================================================
        // STAT CARDS
        // =====================================================================
        $totalTunggakanNominal = Bill::forInstitution($institutionId)
            ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
            ->leftJoin(
                DB::raw('(SELECT bill_id, SUM(amount_paid) AS dibayar FROM payments WHERE deleted_at IS NULL GROUP BY bill_id) p'),
                'bills.id', '=', 'p.bill_id'
            )
            ->select(DB::raw('SUM(bills.total_amount - COALESCE(p.dibayar, 0)) AS total'))
            ->value('total') ?? 0;

        $stats = [
            'total_siswa'             => Student::forInstitution($institutionId)->active()->count(),
            'total_kelas'             => SchoolClass::forInstitution($institutionId)->active()->count(),
            'tagihan_bulan_ini'       => Bill::forInstitution($institutionId)->forPeriod($bulanIni, $tahunIni)->count(),
            'lunas_bulan_ini'         => Bill::forInstitution($institutionId)->forPeriod($bulanIni, $tahunIni)->paid()->count(),
            'sebagian_bulan_ini'      => Bill::forInstitution($institutionId)->forPeriod($bulanIni, $tahunIni)->where('status', 'sebagian')->count(),
            'tunggakan'               => Bill::forInstitution($institutionId)->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])->count(),
            'total_tunggakan_nominal' => (float) $totalTunggakanNominal,
            'pendapatan_hari_ini'     => (float) Payment::forInstitution($institutionId)->forDate(now()->toDateString())->sum('amount_paid'),
            'pendapatan_bulan_ini'    => (float) Payment::forInstitution($institutionId)->forDateRange(now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString())->sum('amount_paid'),
            'transaksi_hari_ini'      => Payment::forInstitution($institutionId)->forDate(now()->toDateString())->count(),
        ];

        // =====================================================================
        // GRAFIK: Pemasukan 6 Bulan Terakhir
        // =====================================================================
        $chartPemasukan = $this->buildPemasukanChart($institutionId);

        // =====================================================================
        // TABEL KILAT: 5 Pembayaran Terbaru
        // =====================================================================
        $pembayaranTerbaru = Payment::forInstitution($institutionId)
            ->with(['student', 'bill.paymentType', 'processor'])
            ->latest('payment_date')
            ->take(5)
            ->get();

        // =====================================================================
        // TABEL KILAT: Top 5 Siswa Tunggakan Terbesar
        // =====================================================================
        $topTunggakan = Bill::forInstitution($institutionId)
            ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
            ->join('students', 'bills.student_id', '=', 'students.id')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->leftJoin(
                DB::raw('(SELECT bill_id, SUM(amount_paid) AS dibayar FROM payments WHERE deleted_at IS NULL GROUP BY bill_id) p2'),
                'bills.id', '=', 'p2.bill_id'
            )
            ->select(
                'students.id AS student_id',
                'students.name AS student_name',
                'classes.name AS class_name',
                DB::raw('COUNT(bills.id) AS jumlah_tagihan'),
                DB::raw('SUM(bills.total_amount - COALESCE(p2.dibayar, 0)) AS total_tunggakan')
            )
            ->groupBy('students.id', 'students.name', 'classes.name')
            ->orderByDesc('total_tunggakan')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'chartPemasukan',
            'pembayaranTerbaru',
            'topTunggakan'
        ));
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    /**
     * Bangun data grafik pemasukan 6 bulan terakhir.
     */
    private function buildPemasukanChart(int $institutionId): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = now()->subMonths($i);
        }

        $rows = Payment::forInstitution($institutionId)
            ->whereDate('payment_date', '>=', now()->subMonths(5)->startOfMonth())
            ->select(
                DB::raw('EXTRACT(YEAR FROM payment_date)::int AS y'),
                DB::raw('EXTRACT(MONTH FROM payment_date)::int AS m'),
                DB::raw('SUM(amount_paid) AS total')
            )
            ->groupBy('y', 'm')
            ->get()
            ->keyBy(fn($r) => $r->y . '-' . $r->m);

        $labels  = [];
        $amounts = [];

        foreach ($months as $d) {
            $labels[]  = substr(nama_bulan($d->month), 0, 3) . ' ' . $d->format('y');
            $amounts[] = (float) ($rows[$d->year . '-' . $d->month]->total ?? 0);
        }

        return compact('labels', 'amounts');
    }
}
