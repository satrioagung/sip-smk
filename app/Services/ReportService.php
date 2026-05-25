<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Service: Laporan & Statistik (ReportService)
 *
 * Menyediakan data terstruktur untuk laporan keuangan sekolah:
 * - Ringkasan harian & bulanan
 * - Rekap tunggakan
 * - Analisis pemasukan per bulan
 * - Data grafik Chart.js
 */
class ReportService
{
    // =========================================================================
    // RINGKASAN HARIAN
    // =========================================================================

    /**
     * Ringkasan transaksi satu hari tertentu.
     */
    public function getDailySummary(int $institutionId, Carbon $date): array
    {
        $dateStr = $date->toDateString();

        $payments = Payment::forInstitution($institutionId)
                           ->whereDate('payment_date', $dateStr)
                           ->with(['student.class', 'bill.paymentType', 'processor'])
                           ->orderBy('payment_date')
                           ->get();

        $byMethod = $payments->groupBy('payment_method')->map(fn ($g) => [
            'count'  => $g->count(),
            'total'  => $g->sum('amount_paid'),
        ]);

        return [
            'date'        => $date,
            'date_label'  => $date->translatedFormat('l, d F Y'),
            'total_count' => $payments->count(),
            'total_amount'=> (float) $payments->sum('amount_paid'),
            'by_method'   => $byMethod,
            'payments'    => $payments,
            'tunai'       => (float) ($byMethod['tunai']['total'] ?? 0),
            'transfer'    => (float) ($byMethod['transfer']['total'] ?? 0),
            'qris'        => (float) ($byMethod['qris']['total'] ?? 0),
        ];
    }

    // =========================================================================
    // RINGKASAN BULANAN
    // =========================================================================

    /**
     * Ringkasan transaksi satu bulan penuh.
     */
    public function getMonthlySummary(int $institutionId, int $month, int $year): array
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end   = $start->copy()->endOfMonth();

        // Total pemasukan
        $totalPemasukan = Payment::forInstitution($institutionId)
                                  ->whereDate('payment_date', '>=', $start)
                                  ->whereDate('payment_date', '<=', $end)
                                  ->sum('amount_paid');

        // Per metode
        $byMethod = Payment::forInstitution($institutionId)
                            ->whereDate('payment_date', '>=', $start)
                            ->whereDate('payment_date', '<=', $end)
                            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount_paid) as total'))
                            ->groupBy('payment_method')
                            ->get()
                            ->keyBy('payment_method');

        // Tagihan bulan ini
        $billStats = Bill::forInstitution($institutionId)
                         ->where('month', $month)
                         ->where('year', $year)
                         ->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
                         ->groupBy('status')
                         ->get()
                         ->keyBy('status');

        // Harian — untuk grafik
        $harian = Payment::forInstitution($institutionId)
                          ->whereDate('payment_date', '>=', $start)
                          ->whereDate('payment_date', '<=', $end)
                          ->select(
                              DB::raw('DATE(payment_date) as tgl'),
                              DB::raw('COUNT(*) as count'),
                              DB::raw('SUM(amount_paid) as total')
                          )
                          ->groupBy(DB::raw('DATE(payment_date)'))
                          ->orderBy('tgl')
                          ->get()
                          ->keyBy('tgl');

        // Isi semua hari dalam bulan (termasuk hari 0)
        $dailyLabels  = [];
        $dailyAmounts = [];
        $current = $start->copy();
        while ($current <= $end) {
            $tgl = $current->toDateString();
            $dailyLabels[]  = $current->format('d');
            $dailyAmounts[] = (float) ($harian[$tgl]['total'] ?? 0);
            $current->addDay();
        }

        return [
            'month'           => $month,
            'year'            => $year,
            'month_label'     => nama_bulan($month) . ' ' . $year,
            'total_pemasukan' => (float) $totalPemasukan,
            'total_transaksi' => Payment::forInstitution($institutionId)
                                        ->whereDate('payment_date', '>=', $start)
                                        ->whereDate('payment_date', '<=', $end)
                                        ->count(),
            'by_method'       => $byMethod,
            'bill_stats'      => $billStats,
            'daily_labels'    => $dailyLabels,
            'daily_amounts'   => $dailyAmounts,
        ];
    }

    // =========================================================================
    // TUNGGAKAN
    // =========================================================================

    /**
     * Daftar tagihan yang belum/sebagian/terlambat bayar.
     */
    public function getReceivables(int $institutionId, array $filters = []): Collection
    {
        $query = Bill::forInstitution($institutionId)
                     ->whereIn('status', [
                         Bill::STATUS_BELUM_BAYAR,
                         Bill::STATUS_SEBAGIAN,
                         Bill::STATUS_LEWAT_JATUH_TEMPO,
                     ])
                     ->with(['student.class', 'paymentType', 'payments'])
                     ->withSum('payments', 'amount_paid');

        if ($kelasId = $filters['kelas_id'] ?? null) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $kelasId));
        }
        if ($jenisId = $filters['payment_type_id'] ?? null) {
            $query->where('payment_type_id', $jenisId);
        }
        if ($bulan = $filters['month'] ?? null) {
            $query->where('month', (int)$bulan);
        }
        if ($tahun = $filters['year'] ?? null) {
            $query->where('year', (int)$tahun);
        }
        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }

        return $query->orderBy('due_date')->get();
    }

    /**
     * Ringkasan tunggakan per kelas.
     */
    public function getReceivablesByClass(int $institutionId, array $filters = []): Collection
    {
        return Bill::forInstitution($institutionId)
                   ->whereIn('status', [
                       Bill::STATUS_BELUM_BAYAR,
                       Bill::STATUS_SEBAGIAN,
                       Bill::STATUS_LEWAT_JATUH_TEMPO,
                   ])
                   ->when($filters['kelas_id'] ?? null, fn($q, $v) => $q->whereHas('student', fn($sq) => $sq->where('class_id', $v)))
                   ->when($filters['payment_type_id'] ?? null, fn($q, $v) => $q->where('payment_type_id', $v))
                   ->join('students', 'bills.student_id', '=', 'students.id')
                   ->join('classes', 'students.class_id', '=', 'classes.id')
                   ->select(
                       'classes.id as class_id',
                       'classes.name as class_name',
                       DB::raw('COUNT(bills.id) as jumlah_tagihan'),
                       DB::raw('COUNT(DISTINCT bills.student_id) as jumlah_siswa'),
                       DB::raw('SUM(bills.total_amount) as total_tagihan'),
                       DB::raw('COALESCE(SUM(p.amount_paid), 0) as total_dibayar'),
                       DB::raw('SUM(bills.total_amount) - COALESCE(SUM(p.amount_paid), 0) as total_tunggakan'),
                   )
                   ->leftJoin(DB::raw('(SELECT bill_id, SUM(amount_paid) as amount_paid FROM payments WHERE deleted_at IS NULL GROUP BY bill_id) p'), 'bills.id', '=', 'p.bill_id')
                   ->groupBy('classes.id', 'classes.name')
                   ->orderBy('classes.name')
                   ->get();
    }

    // =========================================================================
    // PEMASUKAN
    // =========================================================================

    /**
     * Ringkasan pemasukan dengan rentang tanggal bebas.
     */
    public function getIncomeSummary(int $institutionId, array $filters = []): array
    {
        $dari   = Carbon::parse($filters['dari']   ?? now()->startOfMonth())->startOfDay();
        $sampai = Carbon::parse($filters['sampai'] ?? now())->endOfDay();

        $query = Payment::forInstitution($institutionId)
                        ->whereBetween('payment_date', [$dari, $sampai]);

        if ($method = $filters['metode'] ?? null) {
            $query->where('payment_method', $method);
        }

        $total   = (float) $query->sum('amount_paid');
        $count   = $query->count();
        $byType  = Payment::forInstitution($institutionId)
                           ->whereBetween('payment_date', [$dari, $sampai])
                           ->when($filters['metode'] ?? null, fn($q, $v) => $q->where('payment_method', $v))
                           ->join('bills', 'payments.bill_id', '=', 'bills.id')
                           ->join('payment_types', 'bills.payment_type_id', '=', 'payment_types.id')
                           ->select(
                               'payment_types.name as jenis',
                               DB::raw('COUNT(payments.id) as count'),
                               DB::raw('SUM(payments.amount_paid) as total'),
                           )
                           ->groupBy('payment_types.name')
                           ->orderByDesc('total')
                           ->get();

        return [
            'dari'        => $dari,
            'sampai'      => $sampai,
            'total'       => $total,
            'count'       => $count,
            'by_type'     => $byType,
            'avg_per_day' => $dari->diffInDays($sampai) > 0
                             ? $total / $dari->diffInDays($sampai)
                             : $total,
        ];
    }

    // =========================================================================
    // DATA GRAFIK
    // =========================================================================

    /**
     * Data bar chart pemasukan 12 bulan terakhir (untuk dashboard laporan).
     */
    public function getMonthlyChartData(int $institutionId, int $year): array
    {
        $rows = Payment::forInstitution($institutionId)
                        ->whereYear('payment_date', $year)
                        ->select(
                            DB::raw('EXTRACT(MONTH FROM payment_date)::int as bulan'),
                            DB::raw('SUM(amount_paid) as total'),
                            DB::raw('COUNT(*) as count'),
                        )
                        ->groupBy(DB::raw('EXTRACT(MONTH FROM payment_date)'))
                        ->orderBy('bulan')
                        ->get()
                        ->keyBy('bulan');

        $labels  = [];
        $amounts = [];
        $counts  = [];

        for ($m = 1; $m <= 12; $m++) {
            $labels[]  = substr(nama_bulan($m), 0, 3); // Jan, Feb, …
            $amounts[] = (float) ($rows[$m]->total ?? 0);
            $counts[]  = (int)   ($rows[$m]->count ?? 0);
        }

        return compact('labels', 'amounts', 'counts');
    }

    /**
     * Data pie chart status tagihan (untuk dashboard laporan).
     */
    public function getBillStatusChartData(int $institutionId): array
    {
        $rows = Bill::forInstitution($institutionId)
                    ->select('status', DB::raw('COUNT(*) as total'))
                    ->groupBy('status')
                    ->get()
                    ->keyBy('status');

        $statusMap = [
            Bill::STATUS_LUNAS             => ['label' => 'Lunas',          'color' => '#10b981'],
            Bill::STATUS_SEBAGIAN          => ['label' => 'Bayar Sebagian', 'color' => '#f59e0b'],
            Bill::STATUS_BELUM_BAYAR       => ['label' => 'Belum Bayar',    'color' => '#3b82f6'],
            Bill::STATUS_LEWAT_JATUH_TEMPO => ['label' => 'Terlambat',      'color' => '#ef4444'],
            Bill::STATUS_DIBATALKAN        => ['label' => 'Dibatalkan',     'color' => '#94a3b8'],
        ];

        $labels = [];
        $data   = [];
        $colors = [];

        foreach ($statusMap as $status => $info) {
            $labels[] = $info['label'];
            $data[]   = (int) ($rows[$status]->total ?? 0);
            $colors[] = $info['color'];
        }

        return compact('labels', 'data', 'colors');
    }
}
