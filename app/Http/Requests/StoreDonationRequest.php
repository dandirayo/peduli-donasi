<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'yayasan_id' => ['required', 'exists:yayasan,id'],
            'nama_pengirim' => ['required', 'string', 'max:255'],
            'alamat_pengirim' => ['required', 'string', 'max:255'],
            'no_tlp_pengirim' => ['required', 'string', 'max:14', 'min:8'],
            'tujuan_donasi' => ['required', 'string', 'max:255'],
            'kondisi_barang' => ['required', 'string', 'max:255'],
            'jumlah_barang' => ['required', 'numeric', 'min:1'],
            'deskripsi_barang' => ['required', 'string', 'max:255'],
            'image1' => ['required', 'mimetypes:image/jpeg,image/png', 'max:4096'],
            'image2' => ['nullable', 'mimetypes:image/jpeg,image/png', 'max:4096'],
            'image3' => ['nullable', 'mimetypes:image/jpeg,image/png', 'max:4096'],
        ];
    }
}
