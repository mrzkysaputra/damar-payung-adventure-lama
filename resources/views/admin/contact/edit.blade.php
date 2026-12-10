@extends('layouts.admin')
@section('title','Kontak Pengelola')
@section('content')
<h1>Kontak Pengelola</h1>
<div class="card">
    <form method="POST" action="{{ route('admin.contact.update') }}">
        @csrf @method('PUT')
        <label>Nomor WhatsApp (format 62...)
            <input class="input" name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp ?? '') }}" placeholder="6281234567890" required>
        </label>
        <label>Email
            <input class="input" type="email" name="email" value="{{ old('email', $contact->email ?? '') }}">
        </label>
        <label>Alamat
            <input class="input" name="address" value="{{ old('address', $contact->address ?? '') }}">
        </label>
        <button class="btn">Simpan</button>
    </form>
</div>
@endsection