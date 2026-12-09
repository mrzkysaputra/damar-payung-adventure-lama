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

    public function recap(Request $request): View
    {
        $request->validate([
            'mode' => ['nullable', 'in:harian,bulanan'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $mode = $request->input('mode', 'harian');
        $from = $request->date('from') ?? now()->startOfMonth();
        $to = $request->date('to') ?? now();
        $format = $mode === 'bulanan' ? '%Y-%m' : '%Y-%m-%d';

        $base = Transaction::query()
            ->whereBetween('transactions.transaction_date', [$from->toDateString(), $to->toDateString()]);

        $rows = (clone $base)
            ->selectRaw("DATE_FORMAT(transactions.transaction_date, '{$format}') as periode,
                COUNT(*) as jumlah,
                SUM(transactions.visitor_count) as total_pengunjung,
                SUM(transactions.transaction_value) as total_nilai")
            ->groupBy('periode')
            ->orderBy('periode')
            ->get();

        $perItem = (clone $base)
            ->leftJoin('attraction_packages', 'attraction_packages.id', '=', 'transactions.attraction_package_id')
            ->selectRaw("COALESCE(attraction_packages.name, 'Tiket curug') as item,
                SUM(transactions.visitor_count) as total_pengunjung,
                SUM(transactions.transaction_value) as total_nilai")
            ->groupBy('item')
            ->orderByDesc('total_nilai')
            ->get();

        return view('admin.transactions.recap', [
            'rows' => $rows,
            'perItem' => $perItem,
            'mode' => $mode,
            'from' => $from,
            'to' => $to,
            'totalPengunjung' => $rows->sum('total_pengunjung'),
            'totalNilai' => $rows->sum('total_nilai'),
        ]);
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
