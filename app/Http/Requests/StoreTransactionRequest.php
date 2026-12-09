<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'item_type' => ['required', Rule::in(['paket', 'tiket'])],
            'attraction_package_id' => ['required_if:item_type,paket', 'nullable', 'exists:attraction_packages,id'],
            'curug_id' => ['required_if:item_type,tiket', 'nullable', 'exists:curugs,id'],
            'visitor_count' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'transaction_date' => 'tanggal transaksi',
            'item_type' => 'jenis transaksi',
            'attraction_package_id' => 'paket wahana',
            'curug_id' => 'curug',
            'visitor_count' => 'jumlah pengunjung',
        ];
    }
}
