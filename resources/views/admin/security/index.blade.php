@extends('layouts.admin')
@section('title', 'Keamanan Login')
@section('subtitle', 'Keamanan Akun & Log Percobaan Login')
@section('content')
<div class="page-head">
    <div>
        <h1>Keamanan Login Admin</h1>
        <p>Pantau riwayat akses pengelola dan notifikasi otomatis jika terjadi percobaan login mencurigakan.</p>
    </div>
</div>

@if($locked->count())
    <div class="alert alert-error">
        <strong>Login sedang dikunci untuk:</strong>
        <ul>
            @foreach($locked as $row)
                <li>{{ $row->email }} ({{ $row->total }} kali gagal)</li>
            @endforeach
        </ul>
        <small>Kunci terbuka otomatis setelah {{ \App\Services\LoginMonitor::WINDOW }} menit tanpa percobaan gagal baru.</small>
    </div>
@endif

<div class="card sec-status">
    <div class="sec-status-head">
        <span class="sec-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 01-3.4 0"/></svg>
        </span>
        <div>
            <strong>Peringatan Login Mencurigakan Aktif</strong>
            <p>Notifikasi dikirim ke panel semua admin setelah {{ \App\Services\LoginMonitor::THRESHOLD }} kali gagal login.</p>
        </div>
        <span class="chip chip-ok">Aktif</span>
    </div>

    <div class="sec-alerts">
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

        @if($alerts->where('is_read', false)->count())
            <form method="POST" action="{{ route('admin.alerts.readAll') }}" style="margin-top:12px">
                @csrf
                <button class="btn btn-light">Tandai semua dibaca</button>
            </form>
        @endif

        <p class="muted" style="margin:12px 0 0;font-size:.85rem">
            Aturan: {{ \App\Services\LoginMonitor::THRESHOLD }} kali gagal dalam {{ \App\Services\LoginMonitor::WINDOW }} menit memicu notifikasi ke semua admin.
            {{ \App\Services\LoginMonitor::LOCK_AT }} kali gagal mengunci login selama {{ \App\Services\LoginMonitor::WINDOW }} menit.
        </p>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0">Riwayat Percobaan Login</h3>
    <div class="table-scroll">
        <table>
            <tr><th>Waktu</th><th>Alamat IP</th><th>Perangkat</th><th>Status</th></tr>
            @forelse($attempts as $attempt)
            @php
                $gagal = $attempt->status === 'failed';
                $curiga = $gagal
                    && $attempt->attempted_at->gte(now()->subMinutes(\App\Services\LoginMonitor::WINDOW))
                    && $suspicious->contains($attempt->email);
            @endphp
            <tr>
                <td>
                    {{ $attempt->attempted_at->isToday() ? 'Hari ini' : $attempt->attempted_at->format('d/m/Y') }}, {{ $attempt->attempted_at->format('H.i') }} WIB
                    <small class="sub">{{ $attempt->email }}</small>
                </td>
                <td><span class="sec-ip {{ $curiga ? 'bad' : '' }}">{{ $attempt->ip_address }}</span></td>
                <td>{{ $attempt->device }}</td>
                <td>
                    @if(! $gagal)
                        <span class="chip chip-ok">Berhasil</span>
                    @elseif($curiga)
                        <span class="chip chip-bad">Gagal · Mencurigakan</span>
                    @else
                        <span class="chip chip-warn">Gagal</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4">Belum ada riwayat login.</td></tr>
            @endforelse
        </table>
    </div>
    <div style="margin-top:16px">{{ $attempts->links() }}</div>
</div>
@endsection