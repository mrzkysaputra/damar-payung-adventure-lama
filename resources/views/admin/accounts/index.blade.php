@extends('layouts.admin')
@section('title', 'Akun Admin')
@section('content')
<div class="page-head">
    <div>
        <h1>Akun Admin</h1>
        <p>Kelola siapa saja yang boleh masuk ke panel pengelola.</p>
    </div>
    <a class="btn" href="{{ route('admin.accounts.create') }}">+ Tambah Admin</a>
</div>

<div class="card">
    <form method="GET" class="row" style="margin-bottom:12px">
        <input class="input" style="max-width:360px;margin-top:0" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email">
        <button class="btn">Cari</button>
    </form>

    <div class="table-scroll">
        <table>
            <tr><th>Nama</th><th>Email</th><th>Nomor HP</th><th>Aksi</th></tr>
            @forelse($accounts as $account)
            <tr>
                <td>
                    <strong>{{ $account->name }}</strong>
                    @if($account->is(auth()->user()))<span class="badge">Anda</span>@endif
                </td>
                <td>{{ $account->email }}</td>
                <td>{{ $account->phone ?? '-' }}</td>
                <td class="row">
                    <a class="btn btn-light" href="{{ route('admin.accounts.edit', $account) }}">Edit</a>
                    @unless($account->is(auth()->user()))
                    <form method="POST" action="{{ route('admin.accounts.destroy', $account) }}" onsubmit="return confirm('Hapus akun ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                    @endunless
                </td>
            </tr>
            @empty
            <tr><td colspan="4">Belum ada data.</td></tr>
            @endforelse
        </table>
    </div>

    <p class="muted" style="margin:12px 0 0;font-size:.85rem">Akun yang sedang dipakai tidak bisa dihapus. Minimal harus ada satu admin.</p>
    <div style="margin-top:16px">{{ $accounts->links() }}</div>
</div>
@endsection
