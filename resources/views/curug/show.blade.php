@extends('layouts.app')
@section('title',$curug->name)
@section('description',\Illuminate\Support\Str::limit($curug->description, 150))
@section('content')
<p><a href="{{ route('curug.index') }}">← Semua curug</a></p>
<h1>{{ $curug->name }}</h1>
<p class="price">@rupiah($curug->ticket_price) <small class="muted">per orang</small></p>

<div class="card">
    <h2>Tentang</h2>
    <p>{{ $curug->description ?: 'Deskripsi belum tersedia.' }}</p>
    <h3>Fasilitas</h3>
    <p>{{ $curug->facilities ?: '-' }}</p>
    @if(Route::has('ticket.create'))<a class="btn" href="{{ route('ticket.create') }}">Beli Tiket</a>@endif
</div>

@if($curug->photos->count())
<div class="card">
    <h2>Foto Fasilitas</h2>
    <div class="photo-grid">
        @foreach($curug->photos as $photo)
            <figure style="margin:0"><img src="{{ $photo->url }}" alt="{{ $photo->caption ?? $curug->name }}"><figcaption class="muted">{{ $photo->caption }}</figcaption></figure>
        @endforeach
    </div>
</div>
@endif

<div class="card">
    <h2>Ketersediaan 7 Hari ke Depan</h2>
    <div class="table-scroll"><table>
        <tr><th>Tanggal</th><th>Sisa kuota</th></tr>
        @forelse($quotas as $quota)
            <tr>
                <td>{{ $quota->date->translatedFormat('l, d F Y') }}</td>
                <td>@if($quota->remaining > 0)<span class="badge">{{ $quota->remaining }} tersedia</span>@else<span class="badge badge-danger">Penuh</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="2">Kuota belum diatur pengelola.</td></tr>
        @endforelse
    </table></div>
</div>
@endsection
