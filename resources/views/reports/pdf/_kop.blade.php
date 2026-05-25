{{-- PARTIAL: Kop Surat Lembaga (dipakai di semua PDF laporan) --}}
<style>
    @page { margin: 15mm 15mm 20mm 15mm; }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'DejaVu Sans', Arial, sans-serif; font-size:10px; color:#1e293b; line-height:1.5; }

    /* KOP SURAT */
    .kop { display:flex; justify-content:space-between; align-items:flex-start; padding-bottom:10px; margin-bottom:10px; border-bottom: 3px solid #1e40af; }
    .kop-left { display:flex; align-items:center; gap:12px; }
    .kop-logo { width:50px; height:50px; object-fit:contain; }
    .kop-nama h1 { font-size:15px; font-weight:bold; color:#1e40af; }
    .kop-nama p  { font-size:8.5px; color:#64748b; margin-top:1px; }
    .kop-right   { text-align:right; }
    .kop-right .doc-title { font-size:13px; font-weight:bold; color:#1e40af; text-transform:uppercase; }
    .kop-right .doc-meta  { font-size:8.5px; color:#64748b; margin-top:2px; }

    /* GARIS DIVIDER */
    .divider { border-top:1px solid #e2e8f0; margin:8px 0; }

    /* TABEL */
    table { width:100%; border-collapse:collapse; margin-top:8px; }
    thead th { background:#1e40af; color:white; padding:6px 8px; font-size:9.5px; text-align:left; }
    thead th.right { text-align:right; }
    tbody tr:nth-child(even) { background:#f8fafc; }
    tbody td { padding:5px 8px; font-size:9.5px; border-bottom:1px solid #f1f5f9; }
    tbody td.right { text-align:right; }
    tbody td.center { text-align:center; }
    tfoot td { padding:6px 8px; font-size:10px; font-weight:bold; background:#f1f5f9; }
    tfoot td.right { text-align:right; }

    /* STATUS BADGE */
    .badge { padding:1px 5px; border-radius:3px; font-size:8px; font-weight:bold; }
    .badge-lunas   { background:#dcfce7; color:#15803d; }
    .badge-telat   { background:#fee2e2; color:#b91c1c; }
    .badge-sebagian{ background:#fef3c7; color:#b45309; }
    .badge-belum   { background:#dbeafe; color:#1d4ed8; }

    /* FOOTER HALAMAN */
    .page-footer { position:fixed; bottom:5mm; left:0; right:0; text-align:center; font-size:8px; color:#94a3b8; border-top:1px solid #e2e8f0; padding-top:4px; }
    .summary-box { display:flex; gap:10px; margin:10px 0; }
    .summary-item { flex:1; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:8px 10px; }
    .summary-item .label { font-size:8px; color:#64748b; text-transform:uppercase; font-weight:bold; }
    .summary-item .value { font-size:13px; font-weight:bold; color:#1e293b; margin-top:2px; }
    .summary-item .sub   { font-size:8px; color:#94a3b8; }
</style>

<div class="kop">
    <div class="kop-left">
        @if($institution?->logo_path)
            <img class="kop-logo" src="{{ public_path('storage/' . $institution->logo_path) }}" alt="Logo">
        @endif
        <div class="kop-nama">
            <h1>{{ $institution?->name ?? 'Nama Lembaga' }}</h1>
            @if($institution?->address) <p>{{ $institution->address }}</p> @endif
            @if($institution?->phone)   <p>Telp: {{ $institution->phone }}</p> @endif
            @if($institution?->email)   <p>{{ $institution->email }}</p> @endif
        </div>
    </div>
    <div class="kop-right">
        <p class="doc-title">{{ $docTitle ?? 'LAPORAN' }}</p>
        <p class="doc-meta">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
        @if($docPeriode ?? false) <p class="doc-meta">{{ $docPeriode }}</p> @endif
    </div>
</div>

<div class="page-footer">
    {{ $institution?->name }} &bull; Dicetak otomatis oleh Sistem SPP &bull; {{ now()->format('d/m/Y H:i') }}
</div>
