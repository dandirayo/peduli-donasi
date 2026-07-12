<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateYayasanInfoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'logo' => ['nullable', 'mimetypes:image/jpeg,image/png', 'max:4096'],
            'name' => ['required', 'string', 'max:255'],
            'yayasan_id' => ['required', 'exists:yayasan,id'],
        ];
    }
}
