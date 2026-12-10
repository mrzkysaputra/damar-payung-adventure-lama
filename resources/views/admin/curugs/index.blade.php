@extends('layouts.admin')
@section('title','Curug')
@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Curug</h1>
    <a class="btn" href="{{ route('admin.curugs.create') }}">Tambah Curug</a>
</div>
<div class="card">
    <form method="GET" class="row">
        <input class="input" style="max-width:320px" name="q" value="{{ request('q') }}" placeholder="Cari nama curug">
        <button class="btn">Cari</button>
    </form>
</div>
<div class="card">
    <div class="table-scroll"><table>
        <tr><th>Nama</th><th>Harga</th><th>Foto</th><th>Status</th><th>Aksi</th></tr>
        @forelse($curugs as $curug)
        <tr>
            <td>{{ $curug->name }}</td>
            <td>@rupiah($curug->ticket_price)</td>
            <td>{{ $curug->photos_count }}</td>
            <td>{{ $curug->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="row">
                <a class="btn" href="{{ route('admin.curugs.edit',$curug) }}">Edit</a>
                <a class="btn btn-light" href="{{ route('admin.curugs.quotas.index',$curug) }}">Kuota</a>
                <form method="POST" action="{{ route('admin.curugs.destroy',$curug) }}" onsubmit="return confirm('Hapus curug ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5">Belum ada data.</td></tr>
        @endforelse
    </table></div>
    <div style="margin-top:16px">{{ $curugs->links() }}</div>
</div>
@endsection
