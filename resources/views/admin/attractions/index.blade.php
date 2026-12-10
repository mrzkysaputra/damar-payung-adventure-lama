@extends('layouts.admin')
@section('title','Wahana & Paket')
@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Wahana</h1>
    <a class="btn" href="{{ route('admin.attractions.create') }}">Tambah Wahana</a>
</div>
<div class="card">
    <form method="GET" class="row">
        <input class="input" style="max-width:320px" name="q" value="{{ request('q') }}" placeholder="Cari nama wahana">
        <button class="btn">Cari</button>
    </form>
</div>
<div class="card">
    <div class="table-scroll"><table>
        <tr><th>Nama</th><th>Jumlah Paket</th><th>Status</th><th>Aksi</th></tr>
        @forelse($attractions as $attraction)
        <tr>
            <td>{{ $attraction->name }}</td>
            <td>{{ $attraction->packages_count }}</td>
            <td>{{ $attraction->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="row">
                <a class="btn" href="{{ route('admin.attractions.edit',$attraction) }}">Edit & Paket</a>
                <form method="POST" action="{{ route('admin.attractions.destroy',$attraction) }}" onsubmit="return confirm('Hapus wahana ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4">Belum ada data.</td></tr>
        @endforelse
    </table></div>
    <div style="margin-top:16px">{{ $attractions->links() }}</div>
</div>
@endsection