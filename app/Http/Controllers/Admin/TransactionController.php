<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\AttractionPackage;
use App\Models\Curug;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $transactions = Transaction::with(['attractionPackage', 'curug'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')->toString()))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('transaction_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('transaction_date', '<=', $request->date('to')))
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        return view('admin.transactions.create', $this->formData());
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $this->prepare($request->validated());
        $data['user_id'] = $request->user()->id;
        $data['type'] = 'loket';

        Transaction::create($data);

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi loket berhasil dicatat.');
    }

    public function edit(Transaction $transaction): View|RedirectResponse
    {
        if (! $transaction->isLoket()) {
            return $this->onlineLocked();
        }

        return view('admin.transactions.edit', ['transaction' => $transaction] + $this->formData());
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        if (! $transaction->isLoket()) {
            return $this->onlineLocked();
        }

        $transaction->update($this->prepare($request->validated()));

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if (! $transaction->isLoket()) {
            return $this->onlineLocked();
        }

        $transaction->delete();

        return back()->with('success', 'Transaksi dihapus.');
    }

    /** Hitung nilai otomatis: jumlah pengunjung x harga satuan (snapshot saat dicatat). */
    private function prepare(array $data): array
    {
        $isPaket = $data['item_type'] === 'paket';

        $unitPrice = $isPaket
            ? (float) AttractionPackage::findOrFail($data['attraction_package_id'])->price
            : (float) Curug::findOrFail($data['curug_id'])->ticket_price;

        return [
            'transaction_date' => $data['transaction_date'],
            'visitor_count' => $data['visitor_count'],
            'attraction_package_id' => $isPaket ? $data['attraction_package_id'] : null,
            'curug_id' => $isPaket ? null : $data['curug_id'],
            'transaction_value' => $data['visitor_count'] * $unitPrice,
        ];
    }

    private function formData(): array
    {
        return [
            'packages' => AttractionPackage::with('attraction')->orderBy('name')->get(),
            'curugs' => Curug::where('is_active', true)->orderBy('name')->get(),
        ];
    }

    private function onlineLocked(): RedirectResponse
    {
        return redirect()->route('admin.transactions.index')
            ->with('error', 'Transaksi online dibuat otomatis dari pesanan tiket dan tidak dapat diubah di sini.');
    }
}
