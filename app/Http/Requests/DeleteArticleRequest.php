<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteArticleRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null && $this->user()->checkRole('admin');
    }

    public function rules()
    {
        return [
            'id' => ['required', 'exists:articles,id'],
        ];
    }
}
