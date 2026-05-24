<?php

namespace App\Services;

use App\Models\Institution;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Service: Manajemen Lembaga (InstitutionService)
 *
 * Mengelola logika bisnis untuk CRUD lembaga, termasuk:
 * - Upload & optimasi logo
 * - Generate kode lembaga otomatis
 * - Toggle status aktif/nonaktif
 */
class InstitutionService
{
    /**
     * Buat lembaga baru.
     *
     * @param array $data Data lembaga yang sudah divalidasi
     * @throws \Throwable
     */
    public function createInstitution(array $data): Institution
    {
        return DB::transaction(function () use ($data) {
            // Handle upload logo
            if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
                $data['logo_path'] = $this->handleLogoUpload($data['logo']);
            }
            unset($data['logo']);

            // Auto-generate kode jika tidak diisi
            if (empty($data['code'])) {
                $data['code'] = $this->generateCode($data['name'], $data['type']);
            } else {
                $data['code'] = strtoupper(trim($data['code']));
            }

            $data['is_active'] = true;

            $institution = Institution::create($data);

            Log::info("Lembaga baru dibuat: {$institution->name} [{$institution->code}]");

            return $institution;
        });
    }

    /**
     * Update data lembaga yang sudah ada.
     *
     * @param Institution   $institution Lembaga yang akan diupdate
     * @param array         $data        Data baru yang sudah divalidasi
     * @throws \Throwable
     */
    public function updateInstitution(Institution $institution, array $data): Institution
    {
        return DB::transaction(function () use ($institution, $data) {
            // Handle upload logo baru
            if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
                // Hapus logo lama jika ada
                if ($institution->logo_path) {
                    Storage::disk('public')->delete($institution->logo_path);
                }
                $data['logo_path'] = $this->handleLogoUpload($data['logo']);
            }
            unset($data['logo']);

            // Handle hapus logo
            if (isset($data['remove_logo']) && $data['remove_logo']) {
                if ($institution->logo_path) {
                    Storage::disk('public')->delete($institution->logo_path);
                }
                $data['logo_path'] = null;
            }
            unset($data['remove_logo']);

            // Kode lembaga selalu uppercase
            if (isset($data['code'])) {
                $data['code'] = strtoupper(trim($data['code']));
            }

            $institution->update($data);

            Log::info("Lembaga diperbarui: {$institution->name} [{$institution->code}]");

            return $institution->fresh();
        });
    }

    /**
     * Toggle status aktif/nonaktif lembaga.
     *
     * @param Institution $institution
     * @return Institution
     */
    public function toggleStatus(Institution $institution): Institution
    {
        $institution->update(['is_active' => !$institution->is_active]);

        $status = $institution->is_active ? 'diaktifkan' : 'dinonaktifkan';
        Log::info("Lembaga {$institution->name} berhasil {$status}.");

        return $institution;
    }

    /**
     * Nonaktifkan (soft delete) lembaga.
     *
     * Soft delete: data masih ada di DB, tapi is_active = false
     * dan deleted_at terisi.
     *
     * @param Institution $institution
     * @throws \Exception jika lembaga masih memiliki siswa aktif
     */
    public function deleteInstitution(Institution $institution): void
    {
        $siswAktif = $institution->students()->where('status', 'aktif')->count();

        if ($siswAktif > 0) {
            throw new \Exception(
                "Lembaga tidak dapat dihapus karena masih memiliki {$siswAktif} siswa aktif. " .
                "Nonaktifkan atau pindahkan siswa terlebih dahulu."
            );
        }

        DB::transaction(function () use ($institution) {
            $institution->update(['is_active' => false]);
            $institution->delete(); // Soft delete
        });

        Log::info("Lembaga dihapus (soft delete): {$institution->name} [{$institution->code}]");
    }

    /**
     * Handle upload dan simpan logo lembaga.
     *
     * @param UploadedFile $file File gambar logo
     * @return string Path relatif file tersimpan
     */
    public function handleLogoUpload(UploadedFile $file): string
    {
        // Generate nama file unik
        $filename  = 'logo_' . Str::random(16) . '.' . $file->getClientOriginalExtension();
        $directory = 'institutions/logos';

        // Simpan ke storage/public/institutions/logos/
        $path = $file->storeAs($directory, $filename, 'public');

        return $path;
    }

    /**
     * Generate kode lembaga otomatis berdasarkan nama dan jenis.
     *
     * Contoh:
     *   "SDN 001 Cendekia", "SD"  → "SDN001"
     *   "SMPN 2 Harapan",   "SMP" → "SMPN002"
     *   "SMK Harapan Nusantara","SMK" → "SMKHN"
     *
     * @param string $name Nama lembaga
     * @param string $type Jenis sekolah
     * @return string Kode unik lembaga
     */
    public function generateCode(string $name, string $type): string
    {
        // Ambil singkatan dari kata-kata pertama
        $words  = explode(' ', strtoupper(preg_replace('/[^a-zA-Z0-9\s]/', '', $name)));
        $prefix = '';

        foreach ($words as $word) {
            if (strlen($word) <= 1) continue;
            $prefix .= substr($word, 0, 3);
            if (strlen($prefix) >= 6) break;
        }

        $prefix = substr($prefix, 0, 8);

        // Pastikan kode unik dengan menambah suffix angka jika perlu
        $baseCode = $prefix;
        $counter  = 1;

        while (Institution::withTrashed()->where('code', $prefix)->exists()) {
            $prefix  = $baseCode . str_pad($counter, 2, '0', STR_PAD_LEFT);
            $counter++;
        }

        return $prefix;
    }
}
