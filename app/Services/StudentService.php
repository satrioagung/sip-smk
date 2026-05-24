<?php

namespace App\Services;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Service: Manajemen Siswa (StudentService)
 *
 * Mengelola logika bisnis untuk CRUD siswa, termasuk:
 * - Pembuatan akun user portal secara otomatis
 * - Upload foto siswa
 * - Sinkronisasi data saat import Excel
 */
class StudentService
{
    /**
     * Buat data siswa baru beserta akun portal (opsional).
     *
     * @param array $data Data siswa yang sudah divalidasi
     * @param int $institutionId ID lembaga
     * @throws \Throwable
     */
    public function createStudent(array $data, int $institutionId): Student
    {
        return DB::transaction(function () use ($data, $institutionId) {
            // Handle upload foto
            if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
                $data['photo_path'] = $this->handlePhotoUpload($data['photo'], $institutionId);
            }
            unset($data['photo']);

            // Buat akun portal jika diminta
            $userId = null;
            if (!empty($data['create_account']) && !empty($data['parent_email'])) {
                $userId = $this->createPortalAccount($data, $institutionId);
            }
            unset($data['create_account']);

            $student = Student::create(array_merge($data, [
                'institution_id' => $institutionId,
                'user_id'        => $userId,
                'status'         => $data['status'] ?? 'aktif',
            ]));

            return $student;
        });
    }

    /**
     * Update data siswa.
     *
     * @param Student $student Siswa yang akan diupdate
     * @param array $data Data baru yang sudah divalidasi
     */
    public function updateStudent(Student $student, array $data): Student
    {
        return DB::transaction(function () use ($student, $data) {
            // Handle foto baru
            if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
                if ($student->photo_path) {
                    Storage::disk('public')->delete($student->photo_path);
                }
                $data['photo_path'] = $this->handlePhotoUpload($data['photo'], $student->institution_id);
            }
            unset($data['photo']);

            // Handle hapus foto
            if (!empty($data['remove_photo'])) {
                if ($student->photo_path) {
                    Storage::disk('public')->delete($student->photo_path);
                }
                $data['photo_path'] = null;
            }
            unset($data['remove_photo']);

            $student->update($data);

            return $student->fresh();
        });
    }

    /**
     * Upload dan simpan foto siswa.
     *
     * @param UploadedFile $file
     * @param int $institutionId
     * @return string Path relatif
     */
    public function handlePhotoUpload(UploadedFile $file, int $institutionId): string
    {
        $filename  = 'student_' . Str::random(12) . '.' . $file->getClientOriginalExtension();
        $directory = "students/{$institutionId}/photos";

        return $file->storeAs($directory, $filename, 'public');
    }

    /**
     * Buat akun portal siswa/orang tua.
     *
     * @param array $data Data siswa
     * @param int $institutionId
     * @return int User ID
     */
    protected function createPortalAccount(array $data, int $institutionId): int
    {
        // Cek apakah email sudah terdaftar
        $existingUser = User::where('email', $data['parent_email'])->first();
        if ($existingUser) {
            return $existingUser->id;
        }

        // Buat username dari NIS
        $username = 'siswa_' . strtolower($data['nis']);

        $user = User::create([
            'institution_id' => $institutionId,
            'name'           => $data['name'],
            'username'       => $username,
            'email'          => $data['parent_email'],
            'password'       => Hash::make($data['nis']), // Default password = NIS
            'is_active'      => true,
        ]);

        $user->assignRole('siswa');

        return $user->id;
    }

    /**
     * Dapatkan opsi kelas untuk dropdown berdasarkan lembaga.
     *
     * @param int $institutionId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getClassOptions(int $institutionId)
    {
        return SchoolClass::forInstitution($institutionId)
                          ->active()
                          ->with('schoolYear')
                          ->orderBy('grade')
                          ->orderBy('name')
                          ->get();
    }

    /**
     * Generate NIS berikutnya berdasarkan pola yang sudah ada.
     *
     * @param int $institutionId
     * @return string Saran NIS berikutnya
     */
    public function generateNextNis(int $institutionId): string
    {
        $lastStudent = Student::forInstitution($institutionId)
                              ->orderByDesc('nis')
                              ->first();

        if (!$lastStudent) {
            return date('Y') . '001';
        }

        $lastNis = preg_replace('/\D/', '', $lastStudent->nis);
        $next    = intval($lastNis) + 1;

        return str_pad($next, strlen($lastNis), '0', STR_PAD_LEFT);
    }
}
