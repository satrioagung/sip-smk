<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest: Tambah Siswa Baru
 *
 * Validasi lengkap dengan pesan Bahasa Indonesia.
 * NIS harus unik per lembaga (bukan global).
 */
class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('siswa.tambah');
    }

    public function rules(): array
    {
        $institutionId = current_institution_id();

        return [
            'nis'          => ['required', 'string', 'max:20', "unique:students,nis,NULL,id,institution_id,{$institutionId},deleted_at,NULL"],
            'nisn'         => ['nullable', 'string', 'max:20', 'regex:/^[0-9]{10}$/'],
            'name'         => ['required', 'string', 'max:100', 'min:2'],
            'gender'       => ['required', 'in:L,P'],
            'class_id'     => ['required', 'integer', 'exists:classes,id'],
            'birth_date'   => ['nullable', 'date', 'before:today', 'after:1980-01-01'],
            'birth_place'  => ['nullable', 'string', 'max:100'],
            'address'      => ['nullable', 'string', 'max:500'],
            'phone'        => ['nullable', 'string', 'max:20', 'regex:/^(\+62|0)[0-9]{8,14}$/'],
            'parent_name'  => ['nullable', 'string', 'max:100'],
            'parent_phone' => ['nullable', 'string', 'max:20', 'regex:/^(\+62|0)[0-9]{8,14}$/'],
            'parent_email' => ['nullable', 'email', 'max:150'],
            'status'       => ['required', 'in:aktif,nonaktif,lulus,pindah,dikeluarkan'],
            'entry_date'   => ['nullable', 'date'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required'         => 'NIS wajib diisi.',
            'nis.unique'           => 'NIS sudah digunakan oleh siswa lain di lembaga ini.',
            'nis.max'              => 'NIS maksimal 20 karakter.',
            'nisn.regex'           => 'NISN harus berupa 10 digit angka.',
            'name.required'        => 'Nama lengkap wajib diisi.',
            'name.min'             => 'Nama minimal 2 karakter.',
            'name.max'             => 'Nama maksimal 100 karakter.',
            'gender.required'      => 'Jenis kelamin wajib dipilih.',
            'gender.in'            => 'Jenis kelamin harus Laki-laki (L) atau Perempuan (P).',
            'class_id.required'    => 'Kelas wajib dipilih.',
            'class_id.exists'      => 'Kelas yang dipilih tidak valid.',
            'birth_date.date'      => 'Format tanggal lahir tidak valid.',
            'birth_date.before'    => 'Tanggal lahir harus sebelum hari ini.',
            'birth_date.after'     => 'Tanggal lahir tidak valid (terlalu lama).',
            'phone.regex'          => 'Format nomor HP tidak valid. Gunakan format 08xxx atau +628xxx.',
            'parent_phone.regex'   => 'Format nomor HP orang tua tidak valid.',
            'parent_email.email'   => 'Format email orang tua tidak valid.',
            'status.required'      => 'Status siswa wajib dipilih.',
            'status.in'            => 'Status siswa tidak valid.',
            'notes.max'            => 'Catatan maksimal 1000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nis'          => 'NIS',
            'nisn'         => 'NISN',
            'name'         => 'Nama Lengkap',
            'gender'       => 'Jenis Kelamin',
            'class_id'     => 'Kelas',
            'birth_date'   => 'Tanggal Lahir',
            'birth_place'  => 'Tempat Lahir',
            'address'      => 'Alamat',
            'phone'        => 'Nomor HP',
            'parent_name'  => 'Nama Orang Tua',
            'parent_phone' => 'Nomor HP Orang Tua',
            'parent_email' => 'Email Orang Tua',
            'status'       => 'Status',
            'entry_date'   => 'Tanggal Masuk',
            'notes'        => 'Catatan',
        ];
    }
}
