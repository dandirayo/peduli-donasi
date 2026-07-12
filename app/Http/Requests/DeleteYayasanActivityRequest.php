<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteYayasanActivityRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'id' => ['required', 'exists:activity_yayasan,id'],
            'yayasan_id' => ['required', 'exists:yayasan,id'],
        ];
    }
}
