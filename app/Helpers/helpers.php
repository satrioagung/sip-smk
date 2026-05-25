<?php

/**
 * Helper Functions - Sistem SPP Multi-Lembaga
 *
 * Fungsi-fungsi pembantu global untuk format Indonesia:
 * - Format Rupiah
 * - Format tanggal Indonesia
 * - Utilitas lainnya
 */

if (!function_exists('rupiah')) {
    /**
     * Format angka menjadi format Rupiah Indonesia.
     *
     * @param float|int|string $amount Nominal yang akan diformat
     * @param bool $withPrefix Tampilkan prefix "Rp " atau tidak
     * @return string Format Rupiah (mis: Rp 1.500.000)
     *
     * @example rupiah(1500000)      => "Rp 1.500.000"
     * @example rupiah(1500000, false) => "1.500.000"
     */
    function rupiah(float|int|string $amount, bool $withPrefix = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', '.');
        return $withPrefix ? "Rp {$formatted}" : $formatted;
    }
}

if (!function_exists('tanggal_indo')) {
    /**
     * Format tanggal ke format Indonesia.
     *
     * @param string|\Carbon\Carbon|\DateTime|null $date Tanggal yang akan diformat
     * @param bool $withDay Tampilkan nama hari atau tidak
     * @return string Format tanggal Indonesia (mis: Senin, 24 Januari 2025)
     *
     * @example tanggal_indo('2025-01-24')        => "24 Januari 2025"
     * @example tanggal_indo('2025-01-24', true)  => "Senin, 24 Januari 2025"
     */
    function tanggal_indo($date, bool $withDay = false): string
    {
        if (!$date) {
            return '-';
        }

        $carbon = $date instanceof \Carbon\Carbon
                ? $date
                : \Carbon\Carbon::parse($date);

        $namaBulan = [
            1  => 'Januari',   2  => 'Februari', 3  => 'Maret',
            4  => 'April',     5  => 'Mei',       6  => 'Juni',
            7  => 'Juli',      8  => 'Agustus',   9  => 'September',
            10 => 'Oktober',   11 => 'November',  12 => 'Desember',
        ];

        $namaHari = [
            0 => 'Minggu',  1 => 'Senin',  2 => 'Selasa',
            3 => 'Rabu',    4 => 'Kamis',  5 => 'Jumat',
            6 => 'Sabtu',
        ];

        $tanggal = $carbon->day . ' ' . $namaBulan[$carbon->month] . ' ' . $carbon->year;

        if ($withDay) {
            $hari = $namaHari[$carbon->dayOfWeek];
            return "{$hari}, {$tanggal}";
        }

        return $tanggal;
    }
}

if (!function_exists('nama_bulan')) {
    /**
     * Mendapatkan nama bulan dalam Bahasa Indonesia.
     *
     * @param int $month Nomor bulan (1-12)
     * @return string Nama bulan dalam Bahasa Indonesia
     *
     * @example nama_bulan(1)  => "Januari"
     * @example nama_bulan(12) => "Desember"
     */
    function nama_bulan(int $month): string
    {
        $bulan = [
            1  => 'Januari',   2  => 'Februari', 3  => 'Maret',
            4  => 'April',     5  => 'Mei',       6  => 'Juni',
            7  => 'Juli',      8  => 'Agustus',   9  => 'September',
            10 => 'Oktober',   11 => 'November',  12 => 'Desember',
        ];

        return $bulan[$month] ?? '';
    }
}

if (!function_exists('current_institution')) {
    /**
     * Mendapatkan lembaga yang sedang aktif.
     *
     * @return \App\Models\Institution|null
     */
    function current_institution(): ?\App\Models\Institution
    {
        try {
            return app('current_institution');
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('current_institution_id')) {
    /**
     * Mendapatkan ID lembaga yang sedang aktif.
     *
     * @return int|null
     */
    function current_institution_id(): ?int
    {
        $institution = current_institution();
        return $institution?->id ?? auth()->user()?->institution_id;
    }
}

if (!function_exists('format_periode')) {
    /**
     * Format periode bulan/tahun ke format Indonesia.
     *
     * @param int $month Nomor bulan
     * @param int $year Tahun
     * @return string Format periode (mis: Januari 2025)
     *
     * @example format_periode(1, 2025) => "Januari 2025"
     */
    function format_periode(int $month, int $year): string
    {
        return nama_bulan($month) . ' ' . $year;
    }
}

if (!function_exists('status_badge')) {
    /**
     * Generate badge HTML untuk status tagihan.
     *
     * @param string $status Kode status
     * @return string HTML badge
     */
    function status_badge(string $status): string
    {
        $config = match ($status) {
            'lunas'             => ['class' => 'badge-success',   'label' => 'Lunas'],
            'sebagian'          => ['class' => 'badge-warning',   'label' => 'Bayar Sebagian'],
            'belum_bayar'       => ['class' => 'badge-danger',    'label' => 'Belum Bayar'],
            'lewat_jatuh_tempo' => ['class' => 'badge-dark',      'label' => 'Lewat Jatuh Tempo'],
            'dibatalkan'        => ['class' => 'badge-secondary', 'label' => 'Dibatalkan'],
            'aktif'             => ['class' => 'badge-success',   'label' => 'Aktif'],
            'nonaktif'          => ['class' => 'badge-secondary', 'label' => 'Nonaktif'],
            default             => ['class' => 'badge-info',      'label' => ucfirst($status)],
        };

        return "<span class=\"badge {$config['class']}\">{$config['label']}</span>";
    }
}

if (!function_exists('tanggal_singkat')) {
    /**
     * Format tanggal singkat (d/m/Y) Indonesia.
     *
     * @param string|\Carbon\Carbon|\DateTime|null $date
     * @return string Format singkat (mis: 24/01/2025) atau '-'
     */
    function tanggal_singkat($date): string
    {
        if (!$date) {
            return '-';
        }
        $carbon = $date instanceof \Carbon\Carbon ? $date : \Carbon\Carbon::parse($date);
        return $carbon->format('d/m/Y');
    }
}
