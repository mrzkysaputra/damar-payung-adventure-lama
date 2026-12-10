@extends('layouts.admin')
@section('title','Info Keselamatan')
@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Info Jalur & Keselamatan</h1>
    <a class="btn" href="{{ route('admin.safety.create') }}">Tambah Informasi</a>
</div>
<div class="card">
    <div class="table-scroll"><table>
        <tr><th>Judul</th><th>Jenis</th><th>Aksi</th></tr>
        @forelse($items as $item)
        <tr>
            <td>{{ $item->title }}</td>
            <td><span class="badge">{{ $item->type }}</span></td>
            <td class="row">
                <a class="btn" href="{{ route('admin.safety.edit',$item) }}">Edit</a>
                <form method="POST" action="{{ route('admin.safety.destroy',$item) }}" onsubmit="return confirm('Hapus informasi ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3">Belum ada data.</td></tr>
        @endforelse
    </table></div>
    <div style="margin-top:16px">{{ $items->links() }}</div>
</div>
@endsection
