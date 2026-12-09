@extends('layouts.admin')
@section('title', 'Dasbor & Rekap')
@section('content')
<div class="page-head">
    <div>
        <h1>Dasbor & Rekap</h1>
        <p>Selamat datang, {{ auth()->user()->name }}.</p>
    </div>
</div>

<div class="stat-row">
    @foreach($stats as $label => $value)
        <div class="stat"><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
    @endforeach
</div>

<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:8px">
        <h3 style="margin:0">Notifikasi Keamanan</h3>
        @if($alerts->where('is_read', false)->count())
            <form method="POST" action="{{ route('admin.alerts.readAll') }}">
                @csrf
                <button class="btn btn-light">Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    @forelse($alerts as $alert)
        <div class="alert {{ $alert->is_read ? '' : 'alert-error' }}" style="display:flex;justify-content:space-between;gap:12px;align-items:center">
            <span>
                {{ $alert->message }}<br>
                <small class="muted">{{ $alert->created_at->format('d/m/Y H.i') }}</small>
            </span>
            @unless($alert->is_read)
                <form method="POST" action="{{ route('admin.alerts.read', $alert) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-light">Sudah dibaca</button>
                </form>
            @endunless
        </div>
    @empty
        <p class="muted" style="margin:0">Belum ada notifikasi keamanan.</p>
    @endforelse
</div>

<div class="card" style="border-style:dashed">
    <h3 style="margin-top:0">Rekap per Paket</h3>
    <p class="muted" style="margin:0">Rekap pengunjung dan pendapatan per paket akan tampil di sini setelah fitur Input Transaksi Loket selesai.</p>
</div>
@endsection
