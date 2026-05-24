<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller: Manajemen Kelas (ClassController)
 *
 * CRUD kelas untuk Admin Sekolah. Modal-based UI untuk
 * pengalaman yang lebih mulus tanpa pindah halaman.
 */
class ClassController extends Controller
{
    /**
     * Tampilkan daftar kelas lembaga ini.
     */
    public function index(Request $request): View
    {
        $institutionId = current_institution_id();

        $query = SchoolClass::forInstitution($institutionId)
                            ->with(['schoolYear', 'students' => fn($q) => $q->active()])
                            ->withCount(['students' => fn($q) => $q->where('status', 'aktif')]);

        // Filter tahun ajaran
        if ($tahunId = $request->get('tahun_ajaran_id')) {
            $query->where('school_year_id', $tahunId);
        }

        // Filter status
        if ($request->get('status') === 'nonaktif') {
            $query->where('is_active', false);
        } elseif ($request->get('status') !== 'semua') {
            $query->active();
        }

        // Search nama kelas
        if ($cari = $request->get('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'ilike', "%{$cari}%")
                  ->orWhere('homeroom_teacher', 'ilike', "%{$cari}%");
            });
        }

        $kelas = $query->orderBy('grade')->orderBy('name')->paginate(20)->withQueryString();

        $tahunAjaran = SchoolYear::forInstitution($institutionId)
                                 ->orderByDesc('start_date')
                                 ->get();

        // Tahun ajaran aktif untuk default select
        $tahunAktif = $tahunAjaran->where('is_active', true)->first();

        return view('admin.classes.index', compact('kelas', 'tahunAjaran', 'tahunAktif'));
    }

    /**
     * Simpan kelas baru (AJAX/normal POST dari modal).
     */
    public function store(Request $request): RedirectResponse
    {
        $institutionId = current_institution_id();

        $validated = $request->validate([
            'name'             => [
                'required', 'string', 'max:50',
                Rule::unique('classes')->where(fn($q) => $q
                    ->where('institution_id', $institutionId)
                    ->where('school_year_id', $request->school_year_id)
                    ->whereNull('deleted_at')
                ),
            ],
            'school_year_id'   => ['required', 'integer',
                Rule::exists('school_years', 'id')->where('institution_id', $institutionId),
            ],
            'grade'            => ['required', 'integer', 'min:1', 'max:13'],
            'major'            => ['nullable', 'string', 'max:50'],
            'homeroom_teacher' => ['nullable', 'string', 'max:100'],
            'capacity'         => ['nullable', 'integer', 'min:1', 'max:100'],
            'description'      => ['nullable', 'string', 'max:500'],
        ], $this->validationMessages());

        SchoolClass::create(array_merge($validated, [
            'institution_id' => $institutionId,
            'capacity'       => $validated['capacity'] ?? 40,
            'is_active'      => true,
        ]));

        return back()->with('success', "Kelas \"{$validated['name']}\" berhasil ditambahkan!");
    }

    /**
     * Ambil data kelas untuk modal edit (JSON).
     */
    public function show(SchoolClass $kela): JsonResponse
    {
        $this->authorizeClass($kela);
        return response()->json($kela->load('schoolYear'));
    }

    /**
     * Update data kelas.
     */
    public function update(Request $request, SchoolClass $kela): RedirectResponse
    {
        $this->authorizeClass($kela);
        $institutionId = current_institution_id();

        $validated = $request->validate([
            'name'             => [
                'required', 'string', 'max:50',
                Rule::unique('classes')->ignore($kela->id)->where(fn($q) => $q
                    ->where('institution_id', $institutionId)
                    ->where('school_year_id', $request->school_year_id)
                    ->whereNull('deleted_at')
                ),
            ],
            'school_year_id'   => ['required', 'integer',
                Rule::exists('school_years', 'id')->where('institution_id', $institutionId),
            ],
            'grade'            => ['required', 'integer', 'min:1', 'max:13'],
            'major'            => ['nullable', 'string', 'max:50'],
            'homeroom_teacher' => ['nullable', 'string', 'max:100'],
            'capacity'         => ['nullable', 'integer', 'min:1', 'max:100'],
            'description'      => ['nullable', 'string', 'max:500'],
            'is_active'        => ['boolean'],
        ], $this->validationMessages());

        $kela->update($validated);

        return back()->with('success', "Kelas \"{$kela->name}\" berhasil diperbarui!");
    }

    /**
     * Hapus kelas (soft delete).
     */
    public function destroy(SchoolClass $kela): RedirectResponse
    {
        $this->authorizeClass($kela);

        $siswAktif = $kela->students()->where('status', 'aktif')->count();
        if ($siswAktif > 0) {
            return back()->with('error',
                "Kelas tidak dapat dihapus karena masih memiliki {$siswAktif} siswa aktif."
            );
        }

        $nama = $kela->name;
        $kela->update(['is_active' => false]);
        $kela->delete();

        return back()->with('success', "Kelas \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Pastikan kelas milik lembaga yang sedang aktif.
     */
    protected function authorizeClass(SchoolClass $kela): void
    {
        if ($kela->institution_id !== current_institution_id()) {
            abort(403, 'Kelas ini bukan milik lembaga Anda.');
        }
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    protected function validationMessages(): array
    {
        return [
            'name.required'           => 'Nama kelas wajib diisi.',
            'name.unique'             => 'Nama kelas sudah ada untuk tahun ajaran ini.',
            'school_year_id.required' => 'Tahun ajaran wajib dipilih.',
            'school_year_id.exists'   => 'Tahun ajaran yang dipilih tidak valid.',
            'grade.required'          => 'Tingkat kelas wajib diisi.',
            'grade.min'               => 'Tingkat kelas minimal 1.',
            'grade.max'               => 'Tingkat kelas maksimal 13.',
            'capacity.min'            => 'Kapasitas minimal 1 siswa.',
            'capacity.max'            => 'Kapasitas maksimal 100 siswa.',
        ];
    }
}
