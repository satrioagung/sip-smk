<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Request: Simpan / Update Lembaga
 *
 * Digunakan untuk store dan update (method berbeda validasinya).
 */
class InstitutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Akses dikontrol oleh middleware role:super-admin
    }

    public function rules(): array
    {
        // Ambil ID lembaga jika sedang edit (untuk unique ignore)
        $institutionId = $this->route('lembaga')?->id;

        return [
            // Informasi Dasar
            'name'           => ['required', 'string', 'max:100'],
            'code'           => [
                'nullable',
                'string',
                'max:20',
                'alpha_num',
                Rule::unique('institutions', 'code')->ignore($institutionId)->withoutTrashed(),
            ],
            'type'           => ['required', Rule::in(array_keys(\App\Models\Institution::TYPES))],
            'npsn'           => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('institutions', 'npsn')->ignore($institutionId)->withoutTrashed(),
            ],
            'principal_name' => ['nullable', 'string', 'max:100'],
            'description'    => ['nullable', 'string', 'max:1000'],

            // Kontak
            'address'        => ['nullable', 'string', 'max:500'],
            'city'           => ['nullable', 'string', 'max:50'],
            'province'       => ['nullable', 'string', 'max:50'],
            'postal_code'    => ['nullable', 'string', 'max:10', 'regex:/^\d{5}$/'],
            'phone'          => ['nullable', 'string', 'max:20'],
            'email'          => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('institutions', 'email')->ignore($institutionId)->withoutTrashed(),
            ],
            'website'        => ['nullable', 'url', 'max:100'],

            // Logo
            'logo'           => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp,svg',
                'max:2048', // 2MB
            ],
            'remove_logo'    => ['nullable', 'boolean'],

            // Konfigurasi Struk
            'theme_color'    => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'receipt_prefix' => ['nullable', 'string', 'max:10', 'alpha_num'],
            'receipt_footer' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Nama lembaga wajib diisi.',
            'name.max'                => 'Nama lembaga maksimal 100 karakter.',
            'code.alpha_num'          => 'Kode lembaga hanya boleh berisi huruf dan angka.',
            'code.unique'             => 'Kode lembaga sudah digunakan lembaga lain.',
            'type.required'           => 'Jenjang sekolah wajib dipilih.',
            'type.in'                 => 'Jenjang sekolah yang dipilih tidak valid.',
            'npsn.unique'             => 'NPSN ini sudah terdaftar di lembaga lain.',
            'email.unique'            => 'Email ini sudah digunakan lembaga lain.',
            'email.email'             => 'Format email tidak valid.',
            'website.url'             => 'Format website tidak valid (contoh: https://sekolah.sch.id).',
            'postal_code.regex'       => 'Kode pos harus terdiri dari 5 angka.',
            'logo.image'              => 'File logo harus berupa gambar.',
            'logo.mimes'              => 'Format logo yang diperbolehkan: JPG, PNG, WebP, SVG.',
            'logo.max'                => 'Ukuran logo maksimal 2 MB.',
            'theme_color.regex'       => 'Format warna tidak valid (contoh: #2563eb).',
            'receipt_prefix.alpha_num'=> 'Prefix kwitansi hanya boleh berisi huruf dan angka.',
            'receipt_prefix.max'      => 'Prefix kwitansi maksimal 10 karakter.',
            'receipt_footer.max'      => 'Footer kwitansi maksimal 500 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'           => 'nama lembaga',
            'code'           => 'kode lembaga',
            'type'           => 'jenjang sekolah',
            'npsn'           => 'NPSN',
            'principal_name' => 'nama kepala sekolah',
            'address'        => 'alamat',
            'city'           => 'kota',
            'province'       => 'provinsi',
            'postal_code'    => 'kode pos',
            'phone'          => 'nomor telepon',
            'email'          => 'email',
            'website'        => 'website',
            'logo'           => 'logo',
            'theme_color'    => 'warna tema',
            'receipt_prefix' => 'prefix kwitansi',
            'receipt_footer' => 'footer kwitansi',
        ];
    }
}
