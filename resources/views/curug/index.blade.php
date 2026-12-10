@extends('layouts.app')
@section('title','Wisata Curug')
@section('description','Daftar curug di kawasan Damar Payung: Curug Tebela, Curug Gede, Kedung Nila, Kedung Sapi, dan Delik Batu Entep.')
@section('content')
<h1>Wisata Curug</h1>
<p class="muted">Satu tiket berlaku untuk dua curug sekaligus.</p>
<div class="grid grid-3">
    @forelse($curugs as $curug)
        <article class="card">
            @if($photo = $curug->photos->first())
                <img src="{{ $photo->url }}" alt="{{ $curug->name }}" style="width:100%;border-radius:8px;aspect-ratio:4/3;object-fit:cover">
            @endif
            <h3>{{ $curug->name }}</h3>
            <p class="muted">{{ \Illuminate\Support\Str::limit($curug->description, 110) }}</p>
            <p class="price">@rupiah($curug->ticket_price)</p>
            <a class="btn" href="{{ route('curug.show',$curug) }}">Lihat Detail</a>
        </article>
    @empty
        <p class="muted">Data curug belum tersedia.</p>
    @endforelse
</div>
@endsection
