<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null && $this->user()->checkRole('admin');
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['required', 'mimetypes:image/jpeg,image/png,image/webp', 'max:4096'],
        ];
    }
}
