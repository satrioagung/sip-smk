<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest: Update Data Siswa
 *
 * Sama dengan Store tapi NIS unique dikecualikan dari record saat ini.
 */
class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('siswa.edit');
    }

    public function rules(): array
    {
        $institutionId = current_institution_id();
        $studentId     = $this->route('siswa')?->id ?? $this->route('student');

        return [
            'nis'          => [
                'required', 'string', 'max:20',
                Rule::unique('students', 'nis')
                    ->where('institution_id', $institutionId)
                    ->whereNull('deleted_at')
                    ->ignore($studentId),
            ],
            'nisn'         => ['nullable', 'string', 'max:20', 'regex:/^[0-9]{10}$/'],
            'name'         => ['required', 'string', 'max:100', 'min:2'],
            'gender'       => ['required', 'in:L,P'],
            'class_id'     => ['required', 'integer', 'exists:classes,id'],
            'birth_date'   => ['nullable', 'date', 'before:today'],
            'birth_place'  => ['nullable', 'string', 'max:100'],
            'address'      => ['nullable', 'string', 'max:500'],
            'phone'        => ['nullable', 'string', 'max:20', 'regex:/^(\+62|0)[0-9]{8,14}$/'],
            'parent_name'  => ['nullable', 'string', 'max:100'],
            'parent_phone' => ['nullable', 'string', 'max:20', 'regex:/^(\+62|0)[0-9]{8,14}$/'],
            'parent_email' => ['nullable', 'email', 'max:150'],
            'status'       => ['required', 'in:aktif,nonaktif,lulus,pindah,dikeluarkan'],
            'entry_date'   => ['nullable', 'date'],
            'exit_date'    => ['nullable', 'date', 'after_or_equal:entry_date'],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.required'         => 'NIS wajib diisi.',
            'nis.unique'           => 'NIS sudah digunakan oleh siswa lain.',
            'name.required'        => 'Nama lengkap wajib diisi.',
            'gender.required'      => 'Jenis kelamin wajib dipilih.',
            'class_id.required'    => 'Kelas wajib dipilih.',
            'class_id.exists'      => 'Kelas yang dipilih tidak valid.',
            'nisn.regex'           => 'NISN harus berupa 10 digit angka.',
            'phone.regex'          => 'Format nomor HP tidak valid.',
            'parent_phone.regex'   => 'Format nomor HP orang tua tidak valid.',
            'parent_email.email'   => 'Format email tidak valid.',
            'status.required'      => 'Status wajib dipilih.',
            'exit_date.after_or_equal' => 'Tanggal keluar harus setelah atau sama dengan tanggal masuk.',
        ];
    }
}
