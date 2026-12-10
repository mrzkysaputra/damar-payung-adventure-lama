<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SafetyInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'max:150'],
            'type' => ['required', Rule::in(['jalur', 'imbauan'])],
            'content' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'type' => 'jenis', 'content' => 'isi'];
    }
}
