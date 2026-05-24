<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

/**
 * Export: Data Siswa ke Excel
 *
 * Mendukung filter:
 * - class_id  : Filter berdasarkan kelas
 * - status    : Filter berdasarkan status siswa
 * - search    : Search nama atau NIS
 */
class StudentExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, ShouldAutoSize
{
    private int $institutionId;
    private ?int $classId;
    private ?string $status;
    private ?string $search;

    public function __construct(
        int $institutionId,
        ?int $classId   = null,
        ?string $status = null,
        ?string $search = null
    ) {
        $this->institutionId = $institutionId;
        $this->classId       = $classId;
        $this->status        = $status;
        $this->search        = $search;
    }

    /**
     * Query data siswa berdasarkan filter.
     */
    public function query()
    {
        $query = Student::with(['class', 'class.schoolYear'])
                        ->forInstitution($this->institutionId)
                        ->orderBy('name');

        if ($this->classId) {
            $query->inClass($this->classId);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'ilike', "%{$this->search}%")
                  ->orWhere('nis', 'ilike', "%{$this->search}%")
                  ->orWhere('nisn', 'ilike', "%{$this->search}%");
            });
        }

        return $query;
    }

    /**
     * Header kolom Excel.
     */
    public function headings(): array
    {
        return [
            'NIS',
            'NISN',
            'Nama Lengkap',
            'Jenis Kelamin',
            'Kelas',
            'Tahun Ajaran',
            'Nama Orang Tua',
            'No. HP Orang Tua',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'Status',
        ];
    }

    /**
     * Pemetaan data setiap baris siswa.
     *
     * @param Student $student
     */
    public function map($student): array
    {
        return [
            $student->nis,
            $student->nisn ?? '',
            $student->name,
            $student->gender_label,
            $student->class?->name ?? '',
            $student->class?->schoolYear?->name ?? '',
            $student->parent_name ?? '',
            $student->parent_phone ?? '',
            $student->birth_place ?? '',
            $student->birth_date?->format('d/m/Y') ?? '',
            $student->address ?? '',
            $student->status_label,
        ];
    }

    /**
     * Styling header baris pertama.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            // Baris header (1) → background biru gelap, teks putih, bold
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 11],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E40AF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    /**
     * Lebar kolom manual (akan di-override oleh ShouldAutoSize).
     */
    public function columnWidths(): array
    {
        return [
            'A' => 12,  // NIS
            'B' => 14,  // NISN
            'C' => 30,  // Nama
            'D' => 16,  // Jenis Kelamin
            'E' => 15,  // Kelas
            'F' => 18,  // Tahun Ajaran
            'G' => 25,  // Orang Tua
            'H' => 18,  // HP Ortu
            'I' => 20,  // TTL
            'J' => 15,  // Tgl Lahir
            'K' => 35,  // Alamat
            'L' => 12,  // Status
        ];
    }

    /**
     * Nama sheet di Excel.
     */
    public function title(): string
    {
        return 'Data Siswa';
    }
}
