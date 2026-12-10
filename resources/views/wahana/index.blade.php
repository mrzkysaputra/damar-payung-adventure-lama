@extends('layouts.app')
@section('title','Wahana & Paket')
@section('description','River tubing, canyoning, camping, paintball, dan jeep di Damar Payung. Booking wahana melalui WhatsApp pengelola.')
@section('content')
<h1>Wahana & Paket</h1>
<p class="muted">Wahana wajib dipesan lebih dahulu melalui WhatsApp pengelola. Pembayaran DP dan konfirmasi dilakukan di luar website.</p>
<div class="grid grid-3">
    @forelse($attractions as $attraction)
        <article class="card">
            <h3>{{ $attraction->name }}</h3>
            <p class="muted">{{ \Illuminate\Support\Str::limit($attraction->description, 100) }}</p>
            @if($attraction->packages->count())
                <p class="price">mulai @rupiah($attraction->packages->min('price'))</p>
            @endif
            <a class="btn" href="{{ route('wahana.show',$attraction) }}">Lihat Paket</a>
        </article>
    @empty
        <p class="muted">Data wahana belum tersedia.</p>
    @endforelse
</div>
@endsection