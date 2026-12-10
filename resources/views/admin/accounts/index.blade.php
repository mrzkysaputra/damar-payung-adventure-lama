@extends('layouts.admin')
@section('title', 'Akun Admin')
@section('subtitle', 'Manajemen Akun Pengelola')
@section('content')
@php
    // 081234567800 -> +62 812-3456-7800
    $wa = function ($phone) {
        $d = preg_replace('/\D/', '', (string) $phone);
        if ($d === '') return '-';
        $d = '62'.ltrim(preg_replace('/^62/', '', $d), '0');
        $n = substr($d, 2);
        return '+62 '.substr($n, 0, 3).'-'.substr($n, 3, 4).'-'.substr($n, 7);
    };
@endphp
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
            <tr><th>Nama Pengelola</th><th>Email</th><th>Nomor WhatsApp</th><th style="text-align:right">Aksi</th></tr>
            @forelse($accounts as $account)
            <tr>
                <td>
                    <strong>{{ $account->name }}</strong>
                    @if($account->is(auth()->user()))<span class="badge">Anda</span>@endif
                </td>
                <td>{{ $account->email }}</td>
                <td class="wa">{{ $wa($account->phone) }}</td>
                <td class="row" style="justify-content:flex-end">
                    <a class="btn btn-light" href="{{ route('admin.accounts.edit', $account) }}">Ubah</a>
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