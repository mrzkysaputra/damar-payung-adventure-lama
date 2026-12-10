@extends('layouts.app')
@section('title',$attraction->name)
@section('description',\Illuminate\Support\Str::limit($attraction->description, 150))
@section('content')
<p><a href="{{ route('wahana.index') }}">← Semua wahana</a></p>
<h1>{{ $attraction->name }}</h1>
<p>{{ $attraction->description }}</p>

<h2>Paket</h2>
@foreach($attraction->packages as $package)
    <div class="card">
        <div class="row" style="justify-content:space-between">
            <div>
                <h3>{{ $package->name }}</h3>
                <p class="muted">{{ $package->duration ? 'Durasi '.$package->duration.' · ' : '' }}{{ $package->description }}</p>
            </div>
            <div style="text-align:right">
                <p class="price">@rupiah($package->price)</p>
                @if($contact)
                    <a class="btn" target="_blank" rel="noopener"
                       href="{{ $contact->whatsappUrl('Halo Damar Payung, saya ingin booking wahana '.$attraction->name.' paket '.$package->name.'.') }}">Booking via WhatsApp</a>
                @endif
            </div>
        </div>
        @if($package->photos->count())
            <div class="photo-grid" style="margin-top:12px">
                @foreach($package->photos as $photo)
                    <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? $package->name }}">
                @endforeach
            </div>
        @endif
    </div>
@endforeach
@endsection