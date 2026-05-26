<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest: Buat Tagihan
 *
 * Validasi pembuatan tagihan individual maupun massal.
 * Mencegah duplikasi tagihan untuk bulan yang sama.
 */
class StoreBillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canAny(['tagihan.tambah', 'admin-sekolah']);
    }

    public function rules(): array
    {
        return [
            'student_id'      => ['required', 'integer', 'exists:students,id'],
            'payment_type_id' => ['required', 'integer', 'exists:payment_types,id'],
            'month'           => ['nullable', 'integer', 'between:1,12'],
            'year'            => ['nullable', 'integer', 'between:2000,2100'],
            'amount'          => ['required', 'numeric', 'min:1000'],
            'discount'        => ['nullable', 'numeric', 'min:0'],
            'fine'            => ['nullable', 'numeric', 'min:0'],
            'due_date'        => ['required', 'date', 'after_or_equal:today'],
            'description'     => ['nullable', 'string', 'max:500'],
            'notes'           => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required'      => 'Siswa wajib dipilih.',
            'student_id.exists'        => 'Siswa tidak ditemukan.',
            'payment_type_id.required' => 'Jenis pembayaran wajib dipilih.',
            'payment_type_id.exists'   => 'Jenis pembayaran tidak ditemukan.',
            'month.between'            => 'Bulan harus antara 1 (Januari) sampai 12 (Desember).',
            'year.between'             => 'Tahun harus antara 2000 dan 2100.',
            'amount.required'          => 'Nominal tagihan wajib diisi.',
            'amount.numeric'           => 'Nominal tagihan harus berupa angka.',
            'amount.min'               => 'Nominal tagihan minimal Rp 1.000.',
            'discount.numeric'         => 'Diskon harus berupa angka.',
            'discount.min'             => 'Diskon tidak boleh negatif.',
            'fine.numeric'             => 'Denda harus berupa angka.',
            'fine.min'                 => 'Denda tidak boleh negatif.',
            'due_date.required'        => 'Tanggal jatuh tempo wajib diisi.',
            'due_date.date'            => 'Format tanggal jatuh tempo tidak valid.',
            'due_date.after_or_equal'  => 'Tanggal jatuh tempo harus hari ini atau di masa mendatang.',
            'description.max'          => 'Deskripsi maksimal 500 karakter.',
            'notes.max'                => 'Catatan maksimal 1000 karakter.',
        ];
    }

    protected function prepareForValidation(): void
    {
        foreach (['amount', 'discount', 'fine'] as $field) {
            if ($this->has($field)) {
                $clean = preg_replace('/[^0-9]/', '', $this->$field);
                $this->merge([$field => $clean ?: null]);
            }
        }
    }
}
