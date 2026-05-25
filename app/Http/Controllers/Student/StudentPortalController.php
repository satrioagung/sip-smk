<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller: Portal Siswa
 *
 * Mengelola semua halaman portal yang dapat diakses oleh siswa/orang tua:
 * - Dashboard: statistik tagihan + tagihan aktif + riwayat terakhir
 * - Tagihan: daftar semua tagihan dengan filter status
 * - Pembayaran: histori pembayaran + filter tanggal + download struk
 * - Profil: data diri siswa (read-only)
 */
class StudentPortalController extends Controller
{
    // =========================================================================
    // DASHBOARD
    // =========================================================================

    public function dashboard(): View
    {
        $siswa = auth()->user()?->student;

        if (!$siswa) {
            return view('siswa.dashboard', ['siswa' => null, 'stats' => [], 'tagihanAktif' => collect(), 'riwayatTerakhir' => collect(), 'pembayaranTerakhir' => null]);
        }

        // Statistik
        $tagihanQuery    = Bill::where('student_id', $siswa->id);
        $totalTunggakan  = (float) $tagihanQuery->clone()
                            ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                            ->sum('total_amount');

        // Kurangi yang sudah dibayar sebagian
        $sudahBayar = Payment::whereHas('bill', fn($q) => $q->where('student_id', $siswa->id))
                             ->sum('amount_paid');

        $stats = [
            'total_tunggakan'    => max(0, $totalTunggakan - $sudahBayar),
            'jumlah_belum_bayar' => $tagihanQuery->clone()->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])->count(),
            'total_dibayar'      => (float) $sudahBayar,
            'jumlah_lunas'       => $tagihanQuery->clone()->where('status', 'lunas')->count(),
            'total_transaksi'    => Payment::whereHas('bill', fn($q) => $q->where('student_id', $siswa->id))->count(),
        ];

        // Tagihan aktif (belum lunas)
        $tagihanAktif = Bill::where('student_id', $siswa->id)
                            ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                            ->with('paymentType')
                            ->orderByRaw("CASE status WHEN 'lewat_jatuh_tempo' THEN 1 WHEN 'sebagian' THEN 2 ELSE 3 END")
                            ->orderBy('due_date')
                            ->get();

        // Pembayaran terakhir
        $pembayaranTerakhir = Payment::whereHas('bill', fn($q) => $q->where('student_id', $siswa->id))
                                     ->latest('payment_date')->first();

        // Riwayat 3 pembayaran terakhir
        $riwayatTerakhir = Payment::whereHas('bill', fn($q) => $q->where('student_id', $siswa->id))
                                  ->with('bill.paymentType')
                                  ->latest('payment_date')
                                  ->take(3)
                                  ->get();

        return view('siswa.dashboard', compact('siswa', 'stats', 'tagihanAktif', 'pembayaranTerakhir', 'riwayatTerakhir'));
    }

    // =========================================================================
    // TAGIHAN
    // =========================================================================

    public function tagihan(Request $request): View
    {
        $siswa = auth()->user()?->student;

        $query = Bill::where('student_id', $siswa?->id)
                     ->with(['paymentType', 'payments'])
                     ->withSum('payments', 'amount_paid')
                     ->orderByRaw("CASE status WHEN 'lewat_jatuh_tempo' THEN 1 WHEN 'sebagian' THEN 2 WHEN 'belum_bayar' THEN 3 ELSE 4 END")
                     ->orderBy('due_date');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $totalCount = Bill::where('student_id', $siswa?->id)->count();
        $tagihan    = $query->paginate(15)->withQueryString();

        return view('siswa.tagihan', compact('tagihan', 'siswa', 'totalCount'));
    }

    // =========================================================================
    // PEMBAYARAN (RIWAYAT)
    // =========================================================================

    public function pembayaran(Request $request): View
    {
        $siswa = auth()->user()?->student;

        $query = Payment::whereHas('bill', fn($q) => $q->where('student_id', $siswa?->id))
                         ->with(['bill.paymentType'])
                         ->orderByDesc('payment_date');

        if ($dari = $request->get('dari')) {
            $query->whereDate('payment_date', '>=', Carbon::parse($dari));
        }
        if ($sampai = $request->get('sampai')) {
            $query->whereDate('payment_date', '<=', Carbon::parse($sampai));
        }

        $pembayaran = $query->paginate(15)->withQueryString();

        return view('siswa.pembayaran', compact('pembayaran', 'siswa'));
    }

    // =========================================================================
    // PROFIL
    // =========================================================================

    public function profil(): View
    {
        $siswa = auth()->user()?->student?->load('class');
        return view('siswa.profil', compact('siswa'));
    }
}
