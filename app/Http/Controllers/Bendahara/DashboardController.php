<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;

/**
 * Controller: Dashboard Bendahara
 *
 * Menampilkan statistik keuangan harian untuk bendahara.
 */
class DashboardController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $institutionId = current_institution_id();

        $stats = [
            'pendapatan_hari_ini'  => Payment::forInstitution($institutionId)
                                              ->forDate(now()->toDateString())
                                              ->sum('amount_paid'),
            'transaksi_hari_ini'   => Payment::forInstitution($institutionId)
                                              ->forDate(now()->toDateString())
                                              ->count(),
            'pendapatan_bulan_ini' => Payment::forInstitution($institutionId)
                                              ->forDateRange(
                                                  now()->startOfMonth()->toDateString(),
                                                  now()->endOfMonth()->toDateString()
                                              )->sum('amount_paid'),
            'total_tunggakan'      => Bill::forInstitution($institutionId)->overdue()->sum('total_amount'),
            'tunggakan'            => Bill::forInstitution($institutionId)->overdue()->count(),
        ];

        $pembayaranHariIni = Payment::forInstitution($institutionId)
                                    ->forDate(now()->toDateString())
                                    ->with(['student', 'bill.paymentType'])
                                    ->latest('payment_date')
                                    ->get();

        return view('bendahara.dashboard', compact('stats', 'pembayaranHariIni'));
    }
}
