@extends('layouts.app')
@section('title','Kontak')
@section('description','Hubungi pengelola Damar Payung melalui WhatsApp untuk booking wahana dan pertanyaan lainnya.')
@section('content')
<h1>Kontak Pengelola</h1>
<div class="card">
    @if($contact)
        <p><strong>WhatsApp:</strong> {{ $contact->whatsapp }}</p>
        <p><strong>Email:</strong> {{ $contact->email ?: '-' }}</p>
        <p><strong>Alamat:</strong> {{ $contact->address ?: '-' }}</p>
        <a class="btn" target="_blank" rel="noopener" href="{{ $contact->whatsappUrl('Halo Damar Payung, saya ingin bertanya sebelum memesan.') }}">Tanya via WhatsApp</a>
    @else
        <p class="muted">Kontak belum diisi pengelola.</p>
    @endif
</div>

<h2>Klien yang Pernah Bekerja Sama</h2>
<div class="card">
    <ul>
        @forelse($clients as $client)
            <li><strong>{{ $client->name }}</strong>@if($client->type) <span class="badge">{{ $client->type }}</span>@endif</li>
        @empty
            <li class="muted">Belum ada data klien.</li>
        @endforelse
    </ul>
</div>
@endsection