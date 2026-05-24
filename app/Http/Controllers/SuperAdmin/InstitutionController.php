<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\InstitutionRequest;
use App\Models\Institution;
use App\Services\InstitutionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller: Manajemen Lembaga (Super Admin)
 *
 * Mengelola operasi CRUD lembaga yang hanya dapat diakses
 * oleh Super Admin. Menggunakan InstitutionService untuk
 * logika bisnis dan pemisahan concerns.
 */
class InstitutionController extends Controller
{
    public function __construct(
        protected InstitutionService $institutionService
    ) {}

    /**
     * Tampilkan daftar semua lembaga dengan search & filter.
     */
    public function index(Request $request): View
    {
        $query = Institution::withCount([
            'students' => fn($q) => $q->where('status', 'aktif'),
            'users',
        ])->withTrashed(); // Tampilkan juga yang soft-deleted

        // Search
        if ($search = $request->get('cari')) {
            $query->search($search);
        }

        // Filter status
        $status = $request->get('status', 'semua');
        match($status) {
            'aktif'    => $query->where('is_active', true)->whereNull('deleted_at'),
            'nonaktif' => $query->where('is_active', false)->whereNull('deleted_at'),
            'dihapus'  => $query->onlyTrashed(),
            default    => $query->whereNull('deleted_at'),
        };

        // Filter jenis
        if ($type = $request->get('jenis')) {
            $query->where('type', $type);
        }

        $institutions = $query->orderBy('name')->paginate(15)->withQueryString();

        $stats = [
            'total'    => Institution::withTrashed()->count(),
            'aktif'    => Institution::active()->count(),
            'nonaktif' => Institution::where('is_active', false)->count(),
            'dihapus'  => Institution::onlyTrashed()->count(),
        ];

        return view('super-admin.institutions.index', compact(
            'institutions', 'stats'
        ));
    }

    /**
     * Tampilkan form tambah lembaga baru.
     */
    public function create(): View
    {
        $types = Institution::TYPES;
        $provinces = $this->getProvinsiList();

        return view('super-admin.institutions.create', compact('types', 'provinces'));
    }

    /**
     * Simpan lembaga baru ke database.
     */
    public function store(InstitutionRequest $request): RedirectResponse
    {
        try {
            $institution = $this->institutionService->createInstitution(
                $request->validated()
            );

            return redirect()
                ->route('super-admin.institutions.index')
                ->with('success', "Lembaga \"{$institution->name}\" berhasil ditambahkan!");

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan lembaga: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail lembaga.
     */
    public function show(Institution $lembaga): View
    {
        $lembaga->loadCount(['students', 'users', 'bills', 'payments']);
        $lembaga->load(['schoolYears' => fn($q) => $q->orderByDesc('start_date')->take(3)]);

        $totalPendapatan = $lembaga->payments()->sum('amount_paid');

        return view('super-admin.institutions.show', compact('lembaga', 'totalPendapatan'));
    }

    /**
     * Tampilkan form edit lembaga.
     */
    public function edit(Institution $lembaga): View
    {
        $types     = Institution::TYPES;
        $provinces = $this->getProvinsiList();

        return view('super-admin.institutions.edit', compact('lembaga', 'types', 'provinces'));
    }

    /**
     * Update data lembaga.
     */
    public function update(InstitutionRequest $request, Institution $lembaga): RedirectResponse
    {
        try {
            $this->institutionService->updateInstitution($lembaga, $request->validated());

            return redirect()
                ->route('super-admin.institutions.index')
                ->with('success', "Lembaga \"{$lembaga->name}\" berhasil diperbarui!");

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui lembaga: ' . $e->getMessage());
        }
    }

    /**
     * Nonaktifkan lembaga (soft delete).
     *
     * Bukan hapus permanen — data masih bisa dipulihkan.
     */
    public function destroy(Institution $lembaga): RedirectResponse
    {
        try {
            $this->institutionService->deleteInstitution($lembaga);

            return redirect()
                ->route('super-admin.institutions.index')
                ->with('success', "Lembaga \"{$lembaga->name}\" berhasil dihapus. Data dapat dipulihkan jika diperlukan.");

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Toggle status aktif/nonaktif lembaga.
     *
     * Endpoint: POST /super-admin/lembaga/{lembaga}/toggle-status
     */
    public function toggleStatus(Institution $lembaga): RedirectResponse
    {
        $this->institutionService->toggleStatus($lembaga);

        $status = $lembaga->fresh()->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Lembaga \"{$lembaga->name}\" berhasil {$status}.");
    }

    /**
     * Pulihkan lembaga yang sudah di-soft-delete.
     *
     * Endpoint: POST /super-admin/lembaga/{id}/pulihkan
     */
    public function restore(int $id): RedirectResponse
    {
        $lembaga = Institution::onlyTrashed()->findOrFail($id);
        $lembaga->restore();
        $lembaga->update(['is_active' => true]);

        return back()->with('success', "Lembaga \"{$lembaga->name}\" berhasil dipulihkan.");
    }

    /**
     * Daftar provinsi Indonesia.
     */
    protected function getProvinsiList(): array
    {
        return [
            'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau',
            'Jambi', 'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Bengkulu',
            'Lampung', 'DKI Jakarta', 'Jawa Barat', 'Banten', 'Jawa Tengah',
            'DI Yogyakarta', 'Jawa Timur', 'Bali', 'Nusa Tenggara Barat',
            'Nusa Tenggara Timur', 'Kalimantan Barat', 'Kalimantan Tengah',
            'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
            'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat',
            'Sulawesi Selatan', 'Sulawesi Tenggara', 'Maluku', 'Maluku Utara',
            'Papua', 'Papua Barat', 'Papua Selatan', 'Papua Tengah',
            'Papua Pegunungan', 'Papua Barat Daya',
        ];
    }
}
