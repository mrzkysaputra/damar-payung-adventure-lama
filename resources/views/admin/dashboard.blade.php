@extends('layouts.admin')
@section('title', 'Dasbor & Rekap')
@section('content')
    <div class="page-head">
        <div>
            <h1>Dasbor & Rekap</h1>
            <p>Selamat datang, {{ auth()->user()->name }}. Rekap pengunjung akan tampil di sini.</p>
        </div>
    </div>

    @forelse($alerts as $alert)
        <div class="alert {{ $alert->is_read ? '' : 'alert-error' }}">{{ $alert->message }}</div>
    @empty
        <div class="card">Belum ada notifikasi keamanan.</div>
    @endforelse
@endsection
