<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttractionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:100', Rule::unique('attractions', 'name')->ignore($this->route('attraction'))],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            // Hanya dipakai saat membuat wahana baru: paket pertama (1 wahana minimal 1 paket).
            'package_name' => [$this->isMethod('POST') ? 'required' : 'nullable', 'max:100'],
            'package_price' => [$this->isMethod('POST') ? 'required' : 'nullable', 'numeric', 'min:0', 'max:50000000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama wahana',
            'description' => 'deskripsi',
            'package_name' => 'nama paket pertama',
            'package_price' => 'harga paket pertama',
        ];
    }
}