<?php

namespace App\Imports;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

/**
 * Import: Data Siswa dari Excel
 *
 * Format kolom yang diharapkan (dari template):
 * | NIS | NISN | Nama Lengkap | Jenis Kelamin | Kelas | Nama Orang Tua | No. HP Orang Tua | Status |
 *
 * Fitur:
 * - Skip baris duplikat NIS (per lembaga)
 * - Update data jika NIS sudah ada dan kolom 'update' = 'ya'
 * - Validasi per baris dengan laporan error
 * - Chunk reading untuk file besar
 */
class StudentImport implements ToCollection, WithHeadingRow, WithChunkReading, SkipsEmptyRows
{
    private int $institutionId;
    private array $classMap   = [];   // [nama_kelas => id]
    private array $results    = [
        'berhasil' => 0,
        'diperbarui' => 0,
        'gagal'    => 0,
        'errors'   => [],
    ];
    private bool $updateExisting;

    public function __construct(int $institutionId, bool $updateExisting = false)
    {
        $this->institutionId   = $institutionId;
        $this->updateExisting  = $updateExisting;

        // Cache peta nama kelas → ID untuk lookup cepat
        $classes = SchoolClass::forInstitution($institutionId)
                              ->active()
                              ->get();

        foreach ($classes as $class) {
            // Dukung lookup dengan nama lengkap dan nama saja
            $this->classMap[strtolower($class->name)]           = $class->id;
            $this->classMap[strtolower($class->full_name)]      = $class->id;
        }
    }

    /**
     * Proses setiap chunk data dari Excel.
     *
     * @param Collection $rows
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $rowIndex => $row) {
            $rowNumber = $rowIndex + 2; // +2 karena header di baris 1

            // Konversi key ke snake_case dan trim whitespace
            $data = $this->normalizeRow($row->toArray());

            // Skip baris kosong
            if (empty($data['nis']) && empty($data['nama_lengkap'])) {
                continue;
            }

            // Validasi baris
            $errors = $this->validateRow($data, $rowNumber);
            if (!empty($errors)) {
                $this->results['gagal']++;
                $this->results['errors'][] = [
                    'baris'  => $rowNumber,
                    'nis'    => $data['nis'] ?? '-',
                    'nama'   => $data['nama_lengkap'] ?? '-',
                    'pesan'  => implode(', ', $errors),
                ];
                continue;
            }

            // Cek apakah NIS sudah ada
            $existing = Student::forInstitution($this->institutionId)
                               ->where('nis', $data['nis'])
                               ->first();

            if ($existing) {
                if ($this->updateExisting) {
                    $this->updateStudent($existing, $data);
                    $this->results['diperbarui']++;
                } else {
                    $this->results['gagal']++;
                    $this->results['errors'][] = [
                        'baris' => $rowNumber,
                        'nis'   => $data['nis'],
                        'nama'  => $data['nama_lengkap'],
                        'pesan' => "NIS {$data['nis']} sudah terdaftar (aktifkan 'Perbarui data yang sudah ada' untuk menimpa).",
                    ];
                }
                continue;
            }

            // Buat siswa baru
            $this->createStudent($data);
            $this->results['berhasil']++;
        }
    }

    /**
     * Ukuran chunk untuk file besar.
     */
    public function chunkSize(): int
    {
        return 500;
    }

    /**
     * Hasil import untuk ditampilkan ke pengguna.
     */
    public function getResults(): array
    {
        return $this->results;
    }

    // =========================================================================
    // PRIVATE HELPERS
    // =========================================================================

    /**
     * Normalisasi key kolom dari Excel → snake_case bersih.
     */
    private function normalizeRow(array $row): array
    {
        $normalized = [];
        foreach ($row as $key => $value) {
            $cleanKey = strtolower(preg_replace('/[\s\.\-\/]+/', '_', trim($key)));
            $normalized[$cleanKey] = is_string($value) ? trim($value) : $value;
        }
        return $normalized;
    }

    /**
     * Validasi satu baris data.
     *
     * @return array Array pesan error (kosong = valid)
     */
    private function validateRow(array $data, int $rowNumber): array
    {
        $errors = [];

        // NIS wajib
        if (empty($data['nis'])) {
            $errors[] = 'NIS wajib diisi';
        } elseif (strlen($data['nis']) > 20) {
            $errors[] = 'NIS maksimal 20 karakter';
        }

        // Nama wajib
        if (empty($data['nama_lengkap'])) {
            $errors[] = 'Nama lengkap wajib diisi';
        } elseif (strlen($data['nama_lengkap']) > 100) {
            $errors[] = 'Nama lengkap maksimal 100 karakter';
        }

        // Jenis kelamin
        $gender = strtoupper($data['jenis_kelamin'] ?? '');
        if (!in_array($gender, ['L', 'P', 'LAKI-LAKI', 'PEREMPUAN', 'LAKI', 'WANITA'])) {
            $errors[] = "Jenis kelamin tidak valid (gunakan L atau P)";
        }

        // Kelas (opsional, tapi jika ada harus valid)
        if (!empty($data['kelas'])) {
            $kelasKey = strtolower(trim($data['kelas']));
            if (!isset($this->classMap[$kelasKey])) {
                $errors[] = "Kelas '{$data['kelas']}' tidak ditemukan di lembaga ini";
            }
        }

        // NISN (jika ada, harus 10 digit)
        if (!empty($data['nisn']) && !preg_match('/^\d{10}$/', $data['nisn'])) {
            $errors[] = 'NISN harus 10 digit angka';
        }

        return $errors;
    }

    /**
     * Buat siswa baru dari data baris Excel.
     */
    private function createStudent(array $data): Student
    {
        $classId = $this->resolveClassId($data['kelas'] ?? null);
        $gender  = $this->resolveGender($data['jenis_kelamin'] ?? 'L');

        return Student::create([
            'institution_id' => $this->institutionId,
            'nis'            => $data['nis'],
            'nisn'           => $data['nisn'] ?? null,
            'name'           => $data['nama_lengkap'],
            'gender'         => $gender,
            'class_id'       => $classId,
            'parent_name'    => $data['nama_orang_tua'] ?? null,
            'parent_phone'   => $data['no_hp_orang_tua'] ?? ($data['nomor_hp_orang_tua'] ?? null),
            'status'         => $this->resolveStatus($data['status'] ?? 'aktif'),
        ]);
    }

    /**
     * Update siswa yang sudah ada dari data baris Excel.
     */
    private function updateStudent(Student $student, array $data): void
    {
        $classId = $this->resolveClassId($data['kelas'] ?? null);
        $gender  = $this->resolveGender($data['jenis_kelamin'] ?? $student->gender);

        $student->update([
            'nisn'         => $data['nisn'] ?? $student->nisn,
            'name'         => $data['nama_lengkap'],
            'gender'       => $gender,
            'class_id'     => $classId ?? $student->class_id,
            'parent_name'  => $data['nama_orang_tua'] ?? $student->parent_name,
            'parent_phone' => $data['no_hp_orang_tua'] ?? ($data['nomor_hp_orang_tua'] ?? $student->parent_phone),
            'status'       => $this->resolveStatus($data['status'] ?? $student->status),
        ]);
    }

    /**
     * Resolve nama kelas ke ID kelas.
     */
    private function resolveClassId(?string $kelasName): ?int
    {
        if (empty($kelasName)) return null;
        return $this->classMap[strtolower(trim($kelasName))] ?? null;
    }

    /**
     * Normalisasi nilai jenis kelamin.
     */
    private function resolveGender(string $val): string
    {
        $val = strtoupper(trim($val));
        return in_array($val, ['P', 'PEREMPUAN', 'WANITA']) ? 'P' : 'L';
    }

    /**
     * Normalisasi nilai status siswa.
     */
    private function resolveStatus(string $val): string
    {
        $val = strtolower(trim($val));
        $valid = ['aktif', 'lulus', 'pindah', 'dikeluarkan', 'cuti'];
        return in_array($val, $valid) ? $val : 'aktif';
    }
}
