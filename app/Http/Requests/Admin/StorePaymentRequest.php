<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest: Proses Pembayaran
 *
 * Validasi input pembayaran SPP dengan perhitungan kembalian.
 */
class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canAny(['pembayaran.tambah', 'admin-sekolah', 'bendahara']);
    }

    public function rules(): array
    {
        return [
            'bill_id'          => ['required', 'integer', 'exists:bills,id'],
            'amount_paid'      => ['required', 'numeric', 'min:1000'],
            'payment_method'   => ['required', 'in:tunai,transfer,qris,debit,lainnya'],
            'payment_date'     => ['required', 'date', 'before_or_equal:today', 'after_or_equal:2020-01-01'],
            'reference_number' => [
                'nullable', 'string', 'max:100',
                // Wajib untuk transfer/qris
                function ($attribute, $value, $fail) {
                    if (in_array($this->payment_method, ['transfer', 'qris']) && empty($value)) {
                        $fail('Nomor referensi wajib diisi untuk pembayaran transfer/QRIS.');
                    }
                },
            ],
            'proof_file'       => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes'            => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'bill_id.required'        => 'Tagihan wajib dipilih.',
            'bill_id.exists'          => 'Tagihan tidak ditemukan atau sudah dihapus.',
            'amount_paid.required'    => 'Nominal pembayaran wajib diisi.',
            'amount_paid.numeric'     => 'Nominal pembayaran harus berupa angka.',
            'amount_paid.min'         => 'Nominal pembayaran minimal Rp 1.000.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'       => 'Metode pembayaran tidak valid.',
            'payment_date.required'   => 'Tanggal pembayaran wajib diisi.',
            'payment_date.date'       => 'Format tanggal pembayaran tidak valid.',
            'payment_date.before_or_equal' => 'Tanggal pembayaran tidak boleh di masa mendatang.',
            'payment_date.after_or_equal'  => 'Tanggal pembayaran tidak valid.',
            'proof_file.mimes'        => 'Bukti pembayaran harus berformat JPG, PNG, atau PDF.',
            'proof_file.max'          => 'Ukuran file bukti pembayaran maksimal 2MB.',
            'notes.max'               => 'Catatan maksimal 500 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'bill_id'        => 'Tagihan',
            'amount_paid'    => 'Nominal Pembayaran',
            'payment_method' => 'Metode Pembayaran',
            'payment_date'   => 'Tanggal Pembayaran',
            'proof_file'     => 'Bukti Pembayaran',
            'notes'          => 'Catatan',
        ];
    }

    /**
     * Persiapkan data sebelum validasi — bersihkan format Rupiah.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('amount_paid')) {
            // Bersihkan "Rp 1.500.000" → "1500000"
            $clean = preg_replace('/[^0-9]/', '', $this->amount_paid);
            $this->merge(['amount_paid' => $clean]);
        }
    }
}
