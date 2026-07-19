<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKategoriDonasiRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null && $this->user()->checkRole('admin');
    }

    public function rules()
    {
        return [
            'id' => ['required', 'exists:kategori_donasi,id'],
            'name' => ['required', 'string', 'max:255'],
            'css_class_name_icon' => ['required', 'string', 'max:255'],
            'css_class_name_color' => ['nullable', 'string', 'max:255'],
        ];
    }
}
