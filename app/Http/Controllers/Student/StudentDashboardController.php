<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;

/**
 * Controller: Dashboard Siswa
 *
 * Menampilkan ringkasan tagihan dan pembayaran untuk portal siswa.
 */
class StudentDashboardController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $user  = auth()->user();
        $siswa = $user->student()->first();

        $stats = [
            'total_tunggakan'   => 0,
            'jumlah_belum_bayar'=> 0,
            'total_dibayar'     => 0,
            'jumlah_lunas'      => 0,
            'total_transaksi'   => 0,
        ];

        $tagihanAktif = collect();

        if ($siswa) {
            $stats['total_tunggakan']    = Bill::where('student_id', $siswa->id)->unpaid()->sum('total_amount');
            $stats['jumlah_belum_bayar'] = Bill::where('student_id', $siswa->id)->unpaid()->count();
            $stats['total_dibayar']      = Payment::where('student_id', $siswa->id)->sum('amount_paid');
            $stats['jumlah_lunas']       = Bill::where('student_id', $siswa->id)->paid()->count();
            $stats['total_transaksi']    = Payment::where('student_id', $siswa->id)->count();

            $tagihanAktif = Bill::where('student_id', $siswa->id)
                                ->with('paymentType')
                                ->orderByRaw("CASE WHEN status = 'belum_bayar' THEN 0 WHEN status = 'sebagian' THEN 1 ELSE 2 END")
                                ->orderByDesc('year')
                                ->orderByDesc('month')
                                ->take(10)
                                ->get();
        }

        return view('siswa.dashboard', compact('siswa', 'stats', 'tagihanAktif'));
    }
}
