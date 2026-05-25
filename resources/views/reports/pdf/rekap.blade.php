<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pemasukan</title>
</head>
<body>

@php
    $docTitle   = 'REKAP PEMASUKAN';
    $docPeriode = tanggal_indo($summary['dari']) . ' s.d. ' . tanggal_indo($summary['sampai']);
@endphp
@include('reports.pdf._kop')

{{-- RINGKASAN --}}
<div class="summary-box">
    <div class="summary-item">
        <p class="label">Total Pemasukan</p>
        <p class="value" style="color:#059669;">Rp {{ number_format($summary['total'], 0, ',', '.') }}</p>
        <p class="sub">{{ $summary['count'] }} transaksi</p>
    </div>
    <div class="summary-item">
        <p class="label">Rata-Rata Per Hari</p>
        <p class="value">Rp {{ number_format($summary['avg_per_day'], 0, ',', '.') }}</p>
    </div>
    @foreach($summary['by_type']->take(2) as $row)
        <div class="summary-item">
            <p class="label">{{ $row->jenis }}</p>
            <p class="value">Rp {{ number_format($row->total, 0, ',', '.') }}</p>
            <p class="sub">{{ $row->count }} transaksi</p>
        </div>
    @endforeach
</div>

{{-- BREAKDOWN PER JENIS --}}
@if($summary['by_type']->isNotEmpty())
    <p style="font-weight:bold; font-size:9.5px; margin-bottom:4px; color:#475569;">BREAKDOWN PER JENIS PEMBAYARAN</p>
    <table>
        <thead>
            <tr>
                <th>Jenis Pembayaran</th>
                <th class="right" style="width:80px">Transaksi</th>
                <th class="right" style="width:100px">Total</th>
                <th class="right" style="width:60px">%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary['by_type'] as $row)
                <tr>
                    <td>{{ $row->jenis }}</td>
                    <td class="right">{{ number_format($row->count) }}</td>
                    <td class="right" style="font-weight:bold;">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                    <td class="right">{{ $summary['total'] > 0 ? number_format($row->total / $summary['total'] * 100, 1) : 0 }}%</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="right">TOTAL</td>
                <td class="right">{{ number_format($summary['count']) }}</td>
                <td class="right" style="color:#059669;">Rp {{ number_format($summary['total'], 0, ',', '.') }}</td>
                <td class="right">100%</td>
            </tr>
        </tfoot>
    </table>
@endif

{{-- TABEL DETAIL (max 100 rows di PDF) --}}
<p style="font-weight:bold; font-size:9.5px; margin: 10px 0 4px; color:#475569;">DETAIL TRANSAKSI ({{ $payments->count() }} transaksi ditampilkan)</p>
<table>
    <thead>
        <tr>
            <th style="width:25px">#</th>
            <th style="width:80px">Tanggal</th>
            <th style="width:100px">No. Kwitansi</th>
            <th>Nama Siswa</th>
            <th style="width:55px">Kelas</th>
            <th>Jenis</th>
            <th style="width:55px" class="center">Metode</th>
            <th class="right" style="width:85px">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments->take(200) as $i => $bayar)
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td class="center">{{ $bayar->payment_date?->format('d/m/Y') }}</td>
                <td style="font-family:monospace; font-size:8.5px;">{{ $bayar->payment_number }}</td>
                <td>{{ $bayar->student?->name ?? '-' }}</td>
                <td class="center">{{ $bayar->student?->class?->name ?? '-' }}</td>
                <td>{{ $bayar->bill?->paymentType?->name ?? '-' }}</td>
                <td class="center">{{ $bayar->payment_method_label }}</td>
                <td class="right" style="font-weight:bold; color:#059669;">Rp {{ number_format($bayar->amount_paid, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" class="right">TOTAL</td>
            <td class="right" style="color:#059669;">Rp {{ number_format($summary['total'], 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>

@if($payments->count() > 200)
    <p style="font-size:8px; color:#94a3b8; text-align:center; margin-top:5px;">
        * PDF menampilkan 200 transaksi pertama. Gunakan export Excel untuk data lengkap.
    </p>
@endif

<div style="margin-top:25px; display:flex; justify-content:space-between; font-size:9.5px; text-align:center;">
    <div style="width:150px;">
        <p style="color:#64748b;">Mengetahui,</p><div style="height:40px;"></div>
        <p style="border-top:1px solid #94a3b8; padding-top:3px; font-weight:bold;">Kepala Sekolah</p>
    </div>
    <div style="width:150px;">
        <p style="color:#64748b;">Dibuat oleh,</p><div style="height:40px;"></div>
        <p style="border-top:1px solid #94a3b8; padding-top:3px; font-weight:bold;">Bendahara</p>
    </div>
</div>
</body>
</html>
