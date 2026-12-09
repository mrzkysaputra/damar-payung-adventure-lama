@extends('layouts.admin')
@section('title','Rekap Transaksi')
@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Rekap Pengunjung & Transaksi</h1>
    <a class="btn" href="{{ route('admin.transactions.index') }}">Daftar Transaksi</a>
</div>

<div class="card">
    <form method="GET" class="row">
        <select class="input" style="max-width:160px" name="mode">
            <option value="harian" @selected($mode==='harian')>Harian</option>
            <option value="bulanan" @selected($mode==='bulanan')>Bulanan</option>
        </select>
        <input class="input" style="max-width:170px" type="date" name="from" value="{{ $from->toDateString() }}">
        <input class="input" style="max-width:170px" type="date" name="to" value="{{ $to->toDateString() }}">
        <button class="btn">Tampilkan</button>
    </form>
</div>

<div class="card">
    <strong>Total pengunjung:</strong> {{ number_format($totalPengunjung,0,',','.') }}
    &nbsp;·&nbsp;
    <strong>Total nilai:</strong> Rp{{ number_format($totalNilai,0,',','.') }}
</div>

<div class="card">
    <h2>Per Periode ({{ $mode }})</h2>
    <div class="table-scroll">
        <table>
            <tr><th>Periode</th><th>Jumlah Transaksi</th><th>Pengunjung</th><th>Nilai</th></tr>
            @forelse($rows as $row)
            <tr>
                <td>{{ $row->periode }}</td>
                <td>{{ $row->jumlah }}</td>
                <td>{{ $row->total_pengunjung }}</td>
                <td>Rp{{ number_format($row->total_nilai,0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4">Tidak ada data pada rentang ini.</td></tr>
            @endforelse
        </table>
    </div>
</div>

<div class="card">
    <h2>Per Paket / Tiket</h2>
    <div class="table-scroll">
        <table>
            <tr><th>Item</th><th>Pengunjung</th><th>Nilai</th></tr>
            @forelse($perItem as $row)
            <tr>
                <td>{{ $row->item }}</td>
                <td>{{ $row->total_pengunjung }}</td>
                <td>Rp{{ number_format($row->total_nilai,0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="3">Tidak ada data.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection
