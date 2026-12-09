@extends('layouts.admin')
@section('title', 'Tambah Admin')
@section('content')
<div class="page-head">
    <div>
        <h1>Tambah Admin</h1>
        <p>Akun baru langsung bisa dipakai untuk masuk.</p>
    </div>
    <a class="btn btn-light" href="{{ route('admin.accounts.index') }}">← Kembali</a>
</div>
<div class="card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.accounts.store') }}">
        @csrf
        @include('admin.accounts._form')
    </form>
</div>
@endsection
