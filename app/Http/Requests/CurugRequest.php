<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CurugRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:100', Rule::unique('curugs', 'name')->ignore($this->route('curug'))],
            'description' => ['nullable', 'string'],
            'facilities' => ['nullable', 'string'],
            'ticket_price' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama curug', 'description' => 'deskripsi', 'facilities' => 'fasilitas', 'ticket_price' => 'harga tiket'];
    }
}
