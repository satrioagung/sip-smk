<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

/**
 * Controller: Dashboard Admin
 *
 * Menampilkan statistik dan ringkasan data untuk halaman dashboard
 * admin sekolah dan bendahara.
 */
class DashboardController extends BaseAdminController
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index(): \Illuminate\View\View
    {
        $institutionId = $this->institutionId;
        $bulanIni      = now()->month;
        $tahunIni      = now()->year;

        // Statistik ringkasan
        $stats = [
            'total_siswa'       => Student::forInstitution($institutionId)->active()->count(),
            'tagihan_bulan_ini' => Bill::forInstitution($institutionId)
                                       ->forPeriod($bulanIni, $tahunIni)
                                       ->count(),
            'lunas_bulan_ini'   => Bill::forInstitution($institutionId)
                                       ->forPeriod($bulanIni, $tahunIni)
                                       ->paid()
                                       ->count(),
            'tunggakan'         => Bill::forInstitution($institutionId)->overdue()->count(),
            'pendapatan_hari_ini' => Payment::forInstitution($institutionId)
                                             ->forDate(now()->toDateString())
                                             ->sum('amount_paid'),
            'pendapatan_bulan_ini' => Payment::forInstitution($institutionId)
                                              ->forDateRange(
                                                  now()->startOfMonth()->toDateString(),
                                                  now()->endOfMonth()->toDateString()
                                              )
                                              ->sum('amount_paid'),
        ];

        // Pembayaran terbaru (10 data)
        $pembayaranTerbaru = Payment::forInstitution($institutionId)
                                    ->with(['student', 'bill.paymentType'])
                                    ->latest('payment_date')
                                    ->take(10)
                                    ->get();

        // Tagihan yang akan jatuh tempo (7 hari ke depan)
        $jatuhTempoBesok = Bill::forInstitution($institutionId)
                               ->unpaid()
                               ->whereBetween('due_date', [
                                   now()->toDateString(),
                                   now()->addDays(7)->toDateString(),
                               ])
                               ->with('student')
                               ->orderBy('due_date')
                               ->take(10)
                               ->get();

        return view('admin.dashboard', compact(
            'stats',
            'pembayaranTerbaru',
            'jatuhTempoBesok'
        ));
    }
}
