<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:100'],
            'type' => ['nullable', Rule::in(['instansi', 'perusahaan', 'komunitas', 'sekolah'])],
            'description' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama klien',
            'type' => 'jenis klien',
            'description' => 'keterangan',
        ];
    }
}