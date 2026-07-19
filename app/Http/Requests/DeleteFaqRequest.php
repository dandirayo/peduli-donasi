<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteFaqRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null && $this->user()->checkRole('admin');
    }

    public function rules()
    {
        return [
            'id' => ['required', 'exists:faq,id'],
        ];
    }
}
