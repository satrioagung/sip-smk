<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * Export: Template Import Siswa
 *
 * Menghasilkan file Excel template kosong dengan:
 * - Header kolom yang diwarnai
 * - Baris contoh data
 * - Instruksi di bawah tabel
 */
class StudentImportTemplate implements FromArray, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    /**
     * Data contoh (2 baris demonstrasi).
     */
    public function array(): array
    {
        return [
            ['2024001', '0012345678', 'Budi Santoso', 'L', '7A', 'Siti Aminah', '081234567890', 'Aktif'],
            ['2024002', '0087654321', 'Ani Rahayu',   'P', '7B', 'Bapak Rudi',  '082198765432', 'Aktif'],
            // Baris instruksi
            ['← Wajib', '10 digit', 'Nama lengkap siswa', 'L atau P', 'Sesuai nama kelas', 'Opsional', 'Opsional', 'aktif/lulus/pindah/cuti'],
        ];
    }

    /**
     * Header kolom template.
     */
    public function headings(): array
    {
        return [
            'NIS *',
            'NISN',
            'Nama Lengkap *',
            'Jenis Kelamin *',
            'Kelas',
            'Nama Orang Tua',
            'No. HP Orang Tua',
            'Status',
        ];
    }

    /**
     * Styling template.
     */
    public function styles(Worksheet $sheet): void
    {
        // Header baris 1
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E40AF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Baris data contoh (2 & 3)
        $sheet->getStyle('A2:H3')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0F2FE']],
        ]);

        // Baris instruksi (4)
        $sheet->getStyle('A4:H4')->applyFromArray([
            'font'      => ['italic' => true, 'color' => ['argb' => 'FF6B7280'], 'size' => 9],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFEF9C3']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Border semua sel
        $sheet->getStyle('A1:H4')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['argb' => 'FFD1D5DB'],
                ],
            ],
        ]);

        // Freeze header row
        $sheet->freezePane('A2');

        // Tambahkan catatan di bawah
        $sheet->setCellValue('A6', '📝 PANDUAN PENGISIAN:');
        $sheet->setCellValue('A7', '• Kolom bertanda (*) wajib diisi');
        $sheet->setCellValue('A8', '• Jenis Kelamin: isi dengan huruf L (Laki-laki) atau P (Perempuan)');
        $sheet->setCellValue('A9', '• Kelas: isi sesuai nama kelas yang terdaftar di sistem (contoh: 7A, 8B)');
        $sheet->setCellValue('A10', '• NISN: harus tepat 10 digit angka');
        $sheet->setCellValue('A11', '• Status: aktif / lulus / pindah / cuti / dikeluarkan');
        $sheet->setCellValue('A12', '• Hapus baris contoh (baris 2, 3, 4) sebelum mengisi data sebenarnya');

        $sheet->getStyle('A6')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FF1E40AF']],
        ]);
        $sheet->getStyle('A7:A12')->applyFromArray([
            'font' => ['color' => ['argb' => 'FF374151']],
        ]);
    }

    /**
     * Lebar kolom template.
     */
    public function columnWidths(): array
    {
        return [
            'A' => 12,
            'B' => 14,
            'C' => 30,
            'D' => 16,
            'E' => 12,
            'F' => 25,
            'G' => 20,
            'H' => 14,
        ];
    }

    /**
     * Nama sheet.
     */
    public function title(): string
    {
        return 'Template Import Siswa';
    }
}
