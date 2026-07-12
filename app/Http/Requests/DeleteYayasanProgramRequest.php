<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteYayasanProgramRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'id' => ['required', 'exists:program_yayasan,id'],
            'yayasan_id' => ['required', 'exists:yayasan,id'],
        ];
    }
}
