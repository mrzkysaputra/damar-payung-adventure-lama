<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:50000000'],
            'duration' => ['nullable', 'max:50'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama paket',
            'price' => 'harga paket',
            'duration' => 'durasi',
            'description' => 'deskripsi paket',
        ];
    }
}