<?php

namespace App\Observers;

use App\Models\Student;
use App\Services\ActivityLogService;

/**
 * Observer: Siswa
 *
 * Mencatat otomatis setiap perubahan data siswa ke activity_logs.
 * Didaftarkan di AppServiceProvider atau Student model.
 */
class StudentObserver
{
    public function __construct(protected ActivityLogService $logService) {}

    public function created(Student $student): void
    {
        $this->logService->log(
            ActivityLogService::AKSI_TAMBAH,
            $student,
            [
                'description' => "Menambahkan siswa baru: {$student->name} (NIS: {$student->nis})",
                'new_values'  => ['name' => $student->name, 'nis' => $student->nis, 'kelas' => $student->class?->name],
            ]
        );
    }

    public function updated(Student $student): void
    {
        if (!$student->wasChanged() || $student->wasChanged('deleted_at')) {
            return;
        }

        $changed = $student->getChanges();
        unset($changed['updated_at']);

        if (empty($changed)) {
            return;
        }

        $this->logService->log(
            ActivityLogService::AKSI_UBAH,
            $student,
            [
                'description' => "Mengubah data siswa: {$student->name}",
                'old_values'  => array_intersect_key($student->getOriginal(), $changed),
                'new_values'  => $changed,
            ]
        );
    }

    public function deleted(Student $student): void
    {
        $this->logService->log(
            ActivityLogService::AKSI_HAPUS,
            $student,
            ['description' => "Menghapus siswa: {$student->name} (NIS: {$student->nis})"]
        );
    }

    public function restored(Student $student): void
    {
        $this->logService->log(
            ActivityLogService::AKSI_PULIHKAN,
            $student,
            ['description' => "Memulihkan data siswa: {$student->name}"]
        );
    }
}
