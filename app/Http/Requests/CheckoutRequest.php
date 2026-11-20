<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'customer';
    }

    public function rules(): array
    {
        return [
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'shipping_service_id' => [
                'required',
                'integer',
                'exists:shipping_services,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_service_id.required' => 'Pilih ekspedisi terlebih dahulu.',
            'shipping_service_id.exists' => 'Ekspedisi tidak ditemukan.',
        ];
    }
}
