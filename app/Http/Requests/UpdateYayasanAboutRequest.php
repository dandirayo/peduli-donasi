<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateYayasanAboutRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'description' => ['required', 'string', 'max:255'],
            'yayasan_id' => ['required', 'exists:yayasan,id'],
        ];
    }
}
