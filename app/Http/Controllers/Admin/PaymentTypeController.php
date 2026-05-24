<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller: Jenis Pembayaran (PaymentTypeController)
 *
 * CRUD jenis pembayaran untuk Admin Sekolah.
 * UI berbasis modal untuk pengalaman yang lebih efisien.
 */
class PaymentTypeController extends Controller
{
    /**
     * Tampilkan daftar jenis pembayaran.
     */
    public function index(Request $request): View
    {
        $institutionId = current_institution_id();

        $query = PaymentType::forInstitution($institutionId)
                            ->withCount('bills');

        // Search
        if ($cari = $request->get('cari')) {
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'ilike', "%{$cari}%")
                  ->orWhere('code', 'ilike', "%{$cari}%");
            });
        }

        // Filter frekuensi
        if ($freq = $request->get('frekuensi')) {
            $query->where('frequency', $freq);
        }

        // Filter status
        if ($request->get('status') === 'nonaktif') {
            $query->where('is_active', false);
        } else {
            $query->active();
        }

        $jenisPayment = $query->ordered()->paginate(20)->withQueryString();

        // Statistik
        $stats = [
            'total'    => PaymentType::forInstitution($institutionId)->count(),
            'aktif'    => PaymentType::forInstitution($institutionId)->active()->count(),
            'bulanan'  => PaymentType::forInstitution($institutionId)->active()->where('frequency', 'bulanan')->count(),
            'tahunan'  => PaymentType::forInstitution($institutionId)->active()->where('frequency', 'tahunan')->count(),
        ];

        return view('admin.payment-types.index', compact('jenisPayment', 'stats'));
    }

    /**
     * Simpan jenis pembayaran baru (dari modal).
     */
    public function store(Request $request): RedirectResponse
    {
        $institutionId = current_institution_id();

        $validated = $request->validate([
            'name'         => [
                'required', 'string', 'max:100',
                Rule::unique('payment_types')->where(fn($q) => $q
                    ->where('institution_id', $institutionId)
                    ->whereNull('deleted_at')
                ),
            ],
            'code'         => [
                'required', 'string', 'max:20', 'alpha_num',
                Rule::unique('payment_types')->where(fn($q) => $q
                    ->where('institution_id', $institutionId)
                    ->whereNull('deleted_at')
                ),
            ],
            'description'  => ['nullable', 'string', 'max:500'],
            'amount'       => ['required', 'numeric', 'min:0', 'max:999999999'],
            'frequency'    => ['required', Rule::in(['bulanan', 'tahunan', 'sekali', 'bebas'])],
            'is_recurring' => ['boolean'],
            'is_active'    => ['boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], $this->messages());

        PaymentType::create(array_merge($validated, [
            'institution_id' => $institutionId,
            'code'           => strtoupper($validated['code']),
            'is_recurring'   => $request->boolean('is_recurring'),
            'is_active'      => $request->boolean('is_active', true),
            'sort_order'     => $validated['sort_order'] ?? 0,
        ]));

        return back()->with('success', "Jenis pembayaran \"{$validated['name']}\" berhasil ditambahkan!");
    }

    /**
     * Update jenis pembayaran (dari modal edit).
     */
    public function update(Request $request, PaymentType $jenisBayar): RedirectResponse
    {
        $this->authorize($jenisBayar);
        $institutionId = current_institution_id();

        $validated = $request->validate([
            'name'         => [
                'required', 'string', 'max:100',
                Rule::unique('payment_types')->ignore($jenisBayar->id)
                    ->where(fn($q) => $q->where('institution_id', $institutionId)->whereNull('deleted_at')),
            ],
            'code'         => [
                'required', 'string', 'max:20', 'alpha_num',
                Rule::unique('payment_types')->ignore($jenisBayar->id)
                    ->where(fn($q) => $q->where('institution_id', $institutionId)->whereNull('deleted_at')),
            ],
            'description'  => ['nullable', 'string', 'max:500'],
            'amount'       => ['required', 'numeric', 'min:0', 'max:999999999'],
            'frequency'    => ['required', Rule::in(['bulanan', 'tahunan', 'sekali', 'bebas'])],
            'is_recurring' => ['boolean'],
            'is_active'    => ['boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
        ], $this->messages());

        $jenisBayar->update(array_merge($validated, [
            'code'         => strtoupper($validated['code']),
            'is_recurring' => $request->boolean('is_recurring'),
            'is_active'    => $request->boolean('is_active'),
            'sort_order'   => $validated['sort_order'] ?? $jenisBayar->sort_order,
        ]));

        return back()->with('success', "Jenis pembayaran \"{$jenisBayar->name}\" berhasil diperbarui!");
    }

    /**
     * Hapus jenis pembayaran (soft delete).
     */
    public function destroy(PaymentType $jenisBayar): RedirectResponse
    {
        $this->authorize($jenisBayar);

        // Cegah hapus jika masih ada tagihan aktif
        $billsAktif = $jenisBayar->bills()
                                  ->whereIn('status', ['belum_bayar', 'sebagian', 'lewat_jatuh_tempo'])
                                  ->count();

        if ($billsAktif > 0) {
            return back()->with('error',
                "Jenis pembayaran tidak dapat dihapus karena masih memiliki {$billsAktif} tagihan aktif."
            );
        }

        $nama = $jenisBayar->name;
        $jenisBayar->update(['is_active' => false]);
        $jenisBayar->delete();

        return back()->with('success', "Jenis pembayaran \"{$nama}\" berhasil dihapus.");
    }

    protected function authorize(PaymentType $model): void
    {
        if ($model->institution_id !== current_institution_id()) {
            abort(403, 'Akses ditolak.');
        }
    }

    protected function messages(): array
    {
        return [
            'name.required'      => 'Nama jenis pembayaran wajib diisi.',
            'name.unique'        => 'Nama jenis pembayaran ini sudah ada.',
            'code.required'      => 'Kode pembayaran wajib diisi.',
            'code.unique'        => 'Kode pembayaran ini sudah digunakan.',
            'code.alpha_num'     => 'Kode hanya boleh berisi huruf dan angka.',
            'amount.required'    => 'Nominal tagihan wajib diisi.',
            'amount.min'         => 'Nominal tidak boleh negatif.',
            'frequency.required' => 'Frekuensi pembayaran wajib dipilih.',
            'frequency.in'       => 'Frekuensi yang dipilih tidak valid.',
        ];
    }
}
