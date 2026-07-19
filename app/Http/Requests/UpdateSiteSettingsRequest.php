<?php

namespace App\Http\Requests;

use App\Models\SiteSetting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null && $this->user()->checkRole('admin');
    }

    public function rules()
    {
        $rules = [];

        foreach (SiteSetting::defaults() as $key => $setting) {
            if (($setting['type'] ?? 'text') === 'image') {
                $rules['media.' . $key] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

                continue;
            }

            $rules['settings.' . $key] = ['nullable', 'string', 'max:1500'];
        }

        return $rules;
    }
}
