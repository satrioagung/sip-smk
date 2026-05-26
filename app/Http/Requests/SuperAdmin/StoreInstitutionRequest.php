<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest: Buat/Update Lembaga
 *
 * Validasi pendaftaran dan pembaruan data lembaga pendidikan.
 * Hanya dapat diakses oleh Super Admin.
 */
class StoreInstitutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('super-admin');
    }

    public function rules(): array
    {
        $institutionId = $this->route('lembaga')?->id;

        return [
            'name'           => ['required', 'string', 'max:150', 'min:3'],
            'code'           => [
                'required', 'string', 'max:10', 'min:2', 'alpha_num',
                Rule::unique('institutions', 'code')->whereNull('deleted_at')->ignore($institutionId),
            ],
            'type'           => ['required', Rule::in(array_keys(\App\Models\Institution::TYPES))],
            'email'          => ['nullable', 'email', 'max:150'],
            'phone'          => ['nullable', 'string', 'max:20', 'regex:/^(\+62|0)[0-9]{7,14}$/'],
            'address'        => ['nullable', 'string', 'max:500'],
            'city'           => ['nullable', 'string', 'max:100'],
            'province'       => ['nullable', 'string', 'max:100'],
            'postal_code'    => ['nullable', 'string', 'max:10', 'regex:/^[0-9]{5}$/'],
            'npsn'           => ['nullable', 'string', 'max:20'],
            'principal_name' => ['nullable', 'string', 'max:100'],
            'website'        => ['nullable', 'url', 'max:200'],
            'logo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'theme_color'    => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'receipt_prefix' => ['nullable', 'string', 'max:10', 'alpha_num'],
            'receipt_footer' => ['nullable', 'string', 'max:300'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'is_active'      => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Nama lembaga wajib diisi.',
            'name.min'             => 'Nama lembaga minimal 3 karakter.',
            'name.max'             => 'Nama lembaga maksimal 150 karakter.',
            'code.required'        => 'Kode lembaga wajib diisi.',
            'code.unique'          => 'Kode lembaga sudah digunakan. Pilih kode lain.',
            'code.alpha_num'       => 'Kode lembaga hanya boleh berisi huruf dan angka.',
            'code.min'             => 'Kode lembaga minimal 2 karakter.',
            'code.max'             => 'Kode lembaga maksimal 10 karakter.',
            'type.required'        => 'Jenis/jenjang sekolah wajib dipilih.',
            'type.in'              => 'Jenis sekolah tidak valid.',
            'email.email'          => 'Format email tidak valid.',
            'phone.regex'          => 'Format nomor telepon tidak valid.',
            'postal_code.regex'    => 'Kode pos harus 5 digit angka.',
            'website.url'          => 'Format URL website tidak valid. Sertakan https://.',
            'logo.image'           => 'File logo harus berupa gambar.',
            'logo.mimes'           => 'Logo harus berformat JPG, PNG, atau WebP.',
            'logo.max'             => 'Ukuran file logo maksimal 2MB.',
            'theme_color.regex'    => 'Warna tema harus dalam format HEX (#RRGGBB).',
            'receipt_prefix.alpha_num' => 'Prefix kwitansi hanya boleh berisi huruf dan angka.',
            'receipt_prefix.max'   => 'Prefix kwitansi maksimal 10 karakter.',
            'receipt_footer.max'   => 'Footer kwitansi maksimal 300 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'           => 'Nama Lembaga',
            'code'           => 'Kode Lembaga',
            'type'           => 'Jenis Sekolah',
            'email'          => 'Email',
            'phone'          => 'Nomor Telepon',
            'address'        => 'Alamat',
            'city'           => 'Kota',
            'province'       => 'Provinsi',
            'postal_code'    => 'Kode Pos',
            'npsn'           => 'NPSN',
            'principal_name' => 'Nama Kepala Sekolah',
            'website'        => 'Website',
            'logo'           => 'Logo',
            'theme_color'    => 'Warna Tema',
            'receipt_prefix' => 'Prefix Kwitansi',
        ];
    }
}
