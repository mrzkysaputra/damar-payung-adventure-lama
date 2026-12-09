@extends('layouts.admin')
@section('title','Transaksi')
@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Transaksi</h1>
    <div class="row">
        <a class="btn" href="{{ route('admin.transactions.recap') }}">Rekap</a>
        <a class="btn" href="{{ route('admin.transactions.create') }}">Catat Transaksi Loket</a>
    </div>
</div>

<div class="card">
    <form method="GET" class="row">
        <select class="input" style="max-width:180px" name="type">
            <option value="">Semua sumber</option>
            <option value="loket" @selected(request('type')==='loket')>Loket</option>
            <option value="website" @selected(request('type')==='website')>Website</option>
        </select>
        <input class="input" style="max-width:170px" type="date" name="from" value="{{ request('from') }}">
        <input class="input" style="max-width:170px" type="date" name="to" value="{{ request('to') }}">
        <button class="btn">Filter</button>
    </form>
</div>

<div class="card">
    <div class="table-scroll">
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Item</th>
                <th>Pengunjung</th>
                <th>Nilai</th>
                <th>Sumber</th>
                <th>Aksi</th>
            </tr>
            @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                <td>{{ $transaction->attractionPackage?->name ?? ($transaction->curug ? 'Tiket '.$transaction->curug->name : 'Tiket online') }}</td>
                <td>{{ $transaction->visitor_count }}</td>
                <td>Rp{{ number_format($transaction->transaction_value,0,',','.') }}</td>
                <td>{{ $transaction->isLoket() ? 'Loket' : 'Website' }}</td>
                <td class="row">
                    @if($transaction->isLoket())
                        <a class="btn" href="{{ route('admin.transactions.edit',$transaction) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.transactions.destroy',$transaction) }}"
                              onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    @else
                        <span>Otomatis</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6">Belum ada transaksi.</td></tr>
            @endforelse
        </table>
    </div>
    <div style="margin-top:16px">{{ $transactions->links() }}</div>
</div>
@endsection
