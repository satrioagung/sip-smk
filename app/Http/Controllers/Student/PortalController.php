<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;

/**
 * Controller: Portal Siswa
 *
 * Menampilkan informasi tagihan dan riwayat pembayaran
 * untuk siswa atau orang tua yang login.
 */
class PortalController extends Controller
{
    /**
     * Tampilkan daftar tagihan siswa yang login.
     */
    public function tagihan(): \Illuminate\View\View
    {
        $user   = auth()->user();
        $siswa  = $user->student()->first();

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan untuk akun ini.');
        }

        $tagihan = Bill::where('student_id', $siswa->id)
                       ->with(['paymentType', 'payments'])
                       ->orderByDesc('year')
                       ->orderByDesc('month')
                       ->paginate(12);

        return view('portal.tagihan', compact('tagihan', 'siswa'));
    }

    /**
     * Tampilkan riwayat pembayaran siswa yang login.
     */
    public function pembayaran(): \Illuminate\View\View
    {
        $user  = auth()->user();
        $siswa = $user->student()->first();

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan untuk akun ini.');
        }

        $pembayaran = Payment::where('student_id', $siswa->id)
                              ->with(['bill.paymentType', 'processor'])
                              ->latest('payment_date')
                              ->paginate(15);

        return view('portal.pembayaran', compact('pembayaran', 'siswa'));
    }

    /**
     * Tampilkan/unduh kwitansi pembayaran milik siswa.
     */
    public function kwitansi(int $id): \Illuminate\Http\Response
    {
        $user  = auth()->user();
        $siswa = $user->student()->first();

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan untuk akun ini.');
        }

        $pembayaran = Payment::where('id', $id)
                              ->where('student_id', $siswa->id) // Pastikan milik siswa ini
                              ->with(['student', 'bill.paymentType', 'processor'])
                              ->firstOrFail();

        // Generate PDF kwitansi
        $pdf = \PDF::loadView('pdf.kwitansi', compact('pembayaran'));

        return $pdf->download("Kwitansi-{$pembayaran->payment_number}.pdf");
    }
}
