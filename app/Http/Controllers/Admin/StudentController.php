<?php

namespace App\Http\Controllers\Admin;

use App\Exports\StudentExport;
use App\Exports\StudentImportTemplate;
use App\Http\Controllers\Controller;
use App\Imports\StudentImport;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Controller: Manajemen Siswa (StudentController)
 *
 * Resource controller untuk CRUD siswa per lembaga,
 * dilengkapi import Excel dan export Excel.
 */
class StudentController extends Controller
{
    public function __construct(
        protected StudentService $studentService
    ) {}

    /**
     * Tampilkan daftar siswa dengan filter dan search.
     */
    public function index(Request $request): View
    {
        $institutionId = current_institution_id();

        $query = Student::forInstitution($institutionId)
                        ->with(['class', 'class.schoolYear']);

        // Search
        if ($cari = $request->get('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'ilike', "%{$cari}%")
                  ->orWhere('nis', 'ilike', "%{$cari}%")
                  ->orWhere('nisn', 'ilike', "%{$cari}%")
                  ->orWhere('parent_name', 'ilike', "%{$cari}%");
            });
        }

        // Filter kelas
        if ($classId = $request->get('kelas_id')) {
            $query->inClass((int)$classId);
        }

        // Filter status
        $status = $request->get('status', 'aktif');
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        // Filter jenis kelamin
        if ($gender = $request->get('gender')) {
            $query->where('gender', $gender);
        }

        // Urutkan
        $sortBy  = $request->get('sort', 'name');
        $sortDir = $request->get('dir', 'asc');
        $allowedSorts = ['name', 'nis', 'class_id', 'created_at', 'status'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $students = $query->paginate(25)->withQueryString();

        // Data untuk dropdown filter
        $kelasList = SchoolClass::forInstitution($institutionId)
                                ->active()
                                ->orderBy('grade')
                                ->orderBy('name')
                                ->get();

        $totalStats = [
            'semua'  => Student::forInstitution($institutionId)->count(),
            'aktif'  => Student::forInstitution($institutionId)->active()->count(),
            'lulus'  => Student::forInstitution($institutionId)->where('status', 'lulus')->count(),
            'pindah' => Student::forInstitution($institutionId)->where('status', 'pindah')->count(),
        ];

        return view('admin.students.index', compact(
            'students', 'kelasList', 'totalStats'
        ));
    }

    /**
     * Tampilkan form tambah siswa baru.
     */
    public function create(): View
    {
        $institutionId = current_institution_id();
        $kelasList     = $this->studentService->getClassOptions($institutionId);
        $nextNis       = $this->studentService->generateNextNis($institutionId);

        return view('admin.students.create', compact('kelasList', 'nextNis'));
    }

    /**
     * Simpan siswa baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $institutionId = current_institution_id();

        $validated = $request->validate(
            $this->validationRules($institutionId),
            $this->validationMessages()
        );

        try {
            $student = $this->studentService->createStudent($validated, $institutionId);

            return redirect()
                ->route('admin.siswa.show', $student->id)
                ->with('success', "Siswa \"{$student->name}\" berhasil ditambahkan!");

        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan profil siswa + histori pembayaran.
     */
    public function show(int $id): View
    {
        $institutionId = current_institution_id();

        $student = Student::forInstitution($institutionId)
                          ->with(['class.schoolYear', 'user'])
                          ->findOrFail($id);

        $bills = $student->bills()
                         ->with('paymentType')
                         ->orderByDesc('created_at')
                         ->paginate(10, ['*'], 'tagihan_page');

        $payments = $student->payments()
                            ->with('bill.paymentType')
                            ->orderByDesc('payment_date')
                            ->take(10)
                            ->get();

        $stats = [
            'total_tagihan'   => $student->bills()->sum('total_amount'),
            'total_dibayar'   => $student->payments()->sum('amount_paid'),
            'total_tunggakan' => $student->bills()
                                         ->whereIn('status', ['belum_bayar', 'sebagian'])
                                         ->sum('total_amount')
                                 - $student->payments()
                                           ->whereHas('bill', fn($q) => $q->whereIn('status', ['belum_bayar', 'sebagian']))
                                           ->sum('amount_paid'),
        ];

        return view('admin.students.show', compact('student', 'bills', 'payments', 'stats'));
    }

    /**
     * Tampilkan form edit siswa.
     */
    public function edit(int $id): View
    {
        $institutionId = current_institution_id();
        $student       = Student::forInstitution($institutionId)->findOrFail($id);
        $kelasList     = $this->studentService->getClassOptions($institutionId);

        return view('admin.students.edit', compact('student', 'kelasList'));
    }

    /**
     * Update data siswa.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $institutionId = current_institution_id();
        $student       = Student::forInstitution($institutionId)->findOrFail($id);

        $validated = $request->validate(
            $this->validationRules($institutionId, $student->id),
            $this->validationMessages()
        );

        try {
            $this->studentService->updateStudent($student, $validated);

            return redirect()
                ->route('admin.siswa.show', $student->id)
                ->with('success', "Data siswa \"{$student->name}\" berhasil diperbarui!");

        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Soft delete siswa.
     */
    public function destroy(int $id): RedirectResponse
    {
        $institutionId = current_institution_id();
        $student       = Student::forInstitution($institutionId)->findOrFail($id);
        $nama          = $student->name;

        $student->update(['status' => 'pindah']);
        $student->delete();

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', "Data siswa \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Import siswa dari file Excel.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file'            => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
            'update_existing' => ['nullable', 'boolean'],
        ], [
            'file.required' => 'File import wajib dipilih.',
            'file.mimes'    => 'Format file harus XLSX, XLS, atau CSV.',
            'file.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        $institutionId  = current_institution_id();
        $updateExisting = $request->boolean('update_existing', false);

        try {
            $importer = new StudentImport($institutionId, $updateExisting);
            Excel::import($importer, $request->file('file'));

            $results = $importer->getResults();
            $pesan   = "Import selesai: ";
            $parts   = [];

            if ($results['berhasil'] > 0)    $parts[] = "<strong>{$results['berhasil']}</strong> data berhasil ditambahkan";
            if ($results['diperbarui'] > 0)   $parts[] = "<strong>{$results['diperbarui']}</strong> data diperbarui";
            if ($results['gagal'] > 0)        $parts[] = "<strong>{$results['gagal']}</strong> data gagal diimpor";

            $pesan .= implode(', ', $parts) . '.';

            $type = $results['gagal'] > 0 ? 'warning' : 'success';

            return redirect()
                ->route('admin.siswa.index')
                ->with($type, $pesan)
                ->with('import_errors', $results['errors']);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses file: ' . $e->getMessage());
        }
    }

    /**
     * Export daftar siswa ke Excel.
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $institutionId = current_institution_id();
        $filename      = 'data-siswa-' . date('Ymd-His') . '.xlsx';

        return Excel::download(
            new StudentExport(
                $institutionId,
                $request->integer('kelas_id') ?: null,
                $request->get('status'),
                $request->get('cari'),
            ),
            $filename
        );
    }

    /**
     * Download template Excel untuk import.
     */
    public function downloadTemplate(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(
            new StudentImportTemplate(),
            'template-import-siswa.xlsx'
        );
    }

    // =========================================================================
    // HELPERS VALIDASI
    // =========================================================================

    protected function validationRules(int $institutionId, ?int $ignoreId = null): array
    {
        $uniqueNis = Rule::unique('students', 'nis')
                         ->where('institution_id', $institutionId)
                         ->whereNull('deleted_at');

        if ($ignoreId) $uniqueNis = $uniqueNis->ignore($ignoreId);

        return [
            'nis'           => ['required', 'string', 'max:20', $uniqueNis],
            'nisn'          => ['nullable', 'string', 'regex:/^\d{10}$/'],
            'name'          => ['required', 'string', 'max:100'],
            'gender'        => ['required', Rule::in(['L', 'P'])],
            'class_id'      => [
                'nullable', 'integer',
                Rule::exists('classes', 'id')->where('institution_id', $institutionId),
            ],
            'birth_date'    => ['nullable', 'date', 'before:today'],
            'birth_place'   => ['nullable', 'string', 'max:50'],
            'address'       => ['nullable', 'string', 'max:500'],
            'phone'         => ['nullable', 'string', 'max:20'],
            'parent_name'   => ['nullable', 'string', 'max:100'],
            'parent_phone'  => ['nullable', 'string', 'max:20'],
            'parent_email'  => ['nullable', 'email', 'max:100'],
            'entry_date'    => ['nullable', 'date'],
            'status'        => ['required', Rule::in(['aktif', 'lulus', 'pindah', 'dikeluarkan', 'cuti'])],
            'notes'         => ['nullable', 'string', 'max:1000'],
            'photo'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'create_account'=> ['nullable', 'boolean'],
        ];
    }

    protected function validationMessages(): array
    {
        return [
            'nis.required'          => 'NIS wajib diisi.',
            'nis.unique'            => 'NIS ini sudah terdaftar di lembaga ini.',
            'nisn.regex'            => 'NISN harus tepat 10 digit angka.',
            'name.required'         => 'Nama lengkap siswa wajib diisi.',
            'gender.required'       => 'Jenis kelamin wajib dipilih.',
            'gender.in'             => 'Pilih jenis kelamin yang valid (Laki-laki atau Perempuan).',
            'class_id.exists'       => 'Kelas yang dipilih tidak ditemukan.',
            'birth_date.before'     => 'Tanggal lahir tidak boleh di masa depan.',
            'entry_date.date'       => 'Format tanggal masuk tidak valid.',
            'status.required'       => 'Status siswa wajib dipilih.',
            'status.in'             => 'Status siswa yang dipilih tidak valid.',
            'photo.image'           => 'File foto harus berupa gambar.',
            'photo.mimes'           => 'Format foto: JPG, PNG, atau WebP.',
            'photo.max'             => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
