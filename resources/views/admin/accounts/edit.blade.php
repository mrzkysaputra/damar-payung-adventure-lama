@extends('layouts.admin')
@section('title', 'Edit Admin')
@section('content')
<div class="page-head">
    <div>
        <h1>Edit Admin</h1>
        <p>Ubah data akun. Kosongkan kata sandi jika tidak ingin menggantinya.</p>
    </div>
    <a class="btn btn-light" href="{{ route('admin.accounts.index') }}">← Kembali</a>
</div>
<div class="card" style="max-width:600px">
    <form method="POST" action="{{ route('admin.accounts.update', $account) }}">
        @csrf @method('PUT')
        @include('admin.accounts._form')
    </form>
</div>
@endsection
