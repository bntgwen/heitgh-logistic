<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sender_name'  => 'required',
            'phone'        => 'required',
            'service_type' => 'required',
            'item_type'    => 'required',
            'weight'       => 'required',
            'origin'       => 'required',
            'destination'  => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'sender_name'  => 'Nama Pengirim',
            'phone'        => 'Nomor Telepon',
            'service_type' => 'Jenis Layanan',
            'item_type'    => 'Jenis Barang',
            'weight'       => 'Berat Barang',
            'origin'       => 'Kota Asal',
            'destination'  => 'Kota Tujuan',
        ];
    }
}
