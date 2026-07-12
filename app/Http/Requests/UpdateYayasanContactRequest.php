<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateYayasanContactRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'address' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'bank_name' => ['required', 'string', 'max:255'],
            'bank_number' => ['required', 'string', 'max:255'],
            'bank_owner' => ['required', 'string', 'max:255'],
            'yayasan_id' => ['required', 'exists:yayasan,id'],
        ];
    }
}
