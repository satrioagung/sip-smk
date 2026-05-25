<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tunggakan</title>
</head>
<body>

@php
    $docTitle  = 'LAPORAN TUNGGAKAN';
    $docPeriode = 'Per ' . now()->format('d/m/Y');
@endphp

@include('reports.pdf._kop')

{{-- RINGKASAN --}}
<div class="summary-box">
    <div class="summary-item">
        <p class="label">Total Tunggakan</p>
        <p class="value" style="color:#dc2626;">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</p>
        <p class="sub">{{ $tagihan->count() }} tagihan belum lunas</p>
    </div>
    <div class="summary-item">
        <p class="label">Belum Bayar</p>
        <p class="value">{{ $tagihan->where('status','belum_bayar')->count() }}</p>
        <p class="sub">tagihan</p>
    </div>
    <div class="summary-item">
        <p class="label">Bayar Sebagian</p>
        <p class="value" style="color:#b45309;">{{ $tagihan->where('status','sebagian')->count() }}</p>
        <p class="sub">tagihan</p>
    </div>
    <div class="summary-item">
        <p class="label">Terlambat</p>
        <p class="value" style="color:#dc2626;">{{ $tagihan->where('status','lewat_jatuh_tempo')->count() }}</p>
        <p class="sub">tagihan melewati jatuh tempo</p>
    </div>
</div>

{{-- TABEL TUNGGAKAN --}}
<table>
    <thead>
        <tr>
            <th style="width:25px">#</th>
            <th>Nama Siswa</th>
            <th style="width:55px">Kelas</th>
            <th>Jenis Tagihan</th>
            <th style="width:55px" class="center">Periode</th>
            <th class="right" style="width:80px">Tagihan</th>
            <th class="right" style="width:80px">Tunggakan</th>
            <th style="width:60px" class="center">Jatuh Tempo</th>
            <th style="width:65px" class="center">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tagihan as $i => $bill)
            @php
                $paid      = (float)($bill->payments_sum_amount_paid ?? 0);
                $remaining = max(0, $bill->total_amount - $paid);
                $isOverdue = $bill->status === 'lewat_jatuh_tempo';
            @endphp
            <tr style="{{ $isOverdue ? 'background:#fff1f2;' : '' }}">
                <td class="center">{{ $i + 1 }}</td>
                <td><strong>{{ $bill->student?->name }}</strong><br><small style="color:#94a3b8;">{{ $bill->student?->nis }}</small></td>
                <td class="center">{{ $bill->student?->class?->name ?? '-' }}</td>
                <td>{{ $bill->paymentType?->name ?? '-' }}</td>
                <td class="center">{{ $bill->month ? nama_bulan($bill->month).' '.$bill->year : $bill->year }}</td>
                <td class="right">Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</td>
                <td class="right" style="font-weight:bold; color:{{ $isOverdue ? '#dc2626' : '#b45309' }};">Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                <td class="center" style="{{ $isOverdue ? 'color:#dc2626; font-weight:bold;' : '' }}">{{ $bill->due_date?->format('d/m/Y') ?? '-' }}</td>
                <td class="center">
                    @if($bill->status === 'lewat_jatuh_tempo')
                        <span class="badge badge-telat">Terlambat</span>
                    @elseif($bill->status === 'sebagian')
                        <span class="badge badge-sebagian">Sebagian</span>
                    @else
                        <span class="badge badge-belum">Belum</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="center" style="padding:15px; color:#94a3b8;">Tidak ada tunggakan</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6" class="right">TOTAL TUNGGAKAN</td>
            <td class="right" style="color:#dc2626;">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
</table>

{{-- TANDA TANGAN --}}
<div style="margin-top:30px; display:flex; justify-content:space-between; font-size:9.5px; text-align:center;">
    <div style="width:150px;">
        <p style="color:#64748b;">Mengetahui,</p>
        <div style="height:45px;"></div>
        <p style="border-top:1px solid #94a3b8; padding-top:3px; font-weight:bold;">Kepala Sekolah</p>
    </div>
    <div style="width:150px;">
        <p style="color:#64748b;">Dibuat oleh,</p>
        <div style="height:45px;"></div>
        <p style="border-top:1px solid #94a3b8; padding-top:3px; font-weight:bold;">Bendahara</p>
    </div>
</div>

</body>
</html>
