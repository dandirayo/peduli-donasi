<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateYayasanProgramRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'image' => ['nullable', 'mimetypes:image/jpeg,image/png', 'max:4096'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'id' => ['required', 'exists:program_yayasan,id'],
            'yayasan_id' => ['required', 'exists:yayasan,id'],
        ];
    }
}
