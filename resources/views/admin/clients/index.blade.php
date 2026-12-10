@extends('layouts.admin')
@section('title','Klien')
@section('content')
<div class="row" style="justify-content:space-between">
    <h1>Klien</h1>
    <a class="btn" href="{{ route('admin.clients.create') }}">Tambah Klien</a>
</div>
<div class="card">
    <div class="table-scroll"><table>
        <tr><th>Nama</th><th>Jenis</th><th>Aksi</th></tr>
        @forelse($clients as $client)
        <tr>
            <td>{{ $client->name }}</td>
            <td>{{ $client->type ?? '-' }}</td>
            <td class="row">
                <a class="btn" href="{{ route('admin.clients.edit',$client) }}">Edit</a>
                <form method="POST" action="{{ route('admin.clients.destroy',$client) }}" onsubmit="return confirm('Hapus klien ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3">Belum ada data.</td></tr>
        @endforelse
    </table></div>
    <div style="margin-top:16px">{{ $clients->links() }}</div>
</div>
@endsection