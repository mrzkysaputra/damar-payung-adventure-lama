@extends('layouts.admin')
@section('title', 'Keamanan Login')
@section('content')
<div class="page-head">
    <div>
        <h1>Keamanan Login Admin</h1>
        <p>Pantau percobaan login dan notifikasi jika ada yang mencurigakan.</p>
    </div>
    @if($alerts->where('is_read', false)->count())
        <form method="POST" action="{{ route('admin.alerts.readAll') }}">
            @csrf
            <button class="btn btn-light">Tandai semua dibaca</button>
        </form>
    @endif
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

<div class="card" style="margin-top:0">
    <h3 style="margin-top:0">Notifikasi Keamanan</h3>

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

    <p class="muted" style="margin:12px 0 0;font-size:.85rem">
        Aturan: {{ \App\Services\LoginMonitor::THRESHOLD }} kali gagal dalam {{ \App\Services\LoginMonitor::WINDOW }} menit memicu notifikasi ke semua admin.
        {{ \App\Services\LoginMonitor::LOCK_AT }} kali gagal mengunci login selama {{ \App\Services\LoginMonitor::WINDOW }} menit.
    </p>
</div>

<div class="card">
    <h3 style="margin-top:0">Riwayat Percobaan Login</h3>
    <div class="table-scroll">
        <table>
            <tr><th>Waktu</th><th>Email</th><th>Alamat IP</th><th>Status</th></tr>
            @forelse($attempts as $attempt)
            <tr>
                <td>{{ $attempt->attempted_at->format('d/m/Y H.i') }}</td>
                <td>{{ $attempt->email }}</td>
                <td>{{ $attempt->ip_address }}</td>
                <td>
                    @if($attempt->status === 'success')
                        <span class="badge">Berhasil</span>
                    @else
                        <span class="badge badge-danger">Gagal</span>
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
