@extends('layouts.app')
@section('title','Masuk Admin')
@section('content')
<div class="card narrow">
    <h1>Masuk Admin</h1>
    <p class="muted">Halaman ini khusus pengelola Damar Payung.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Email
            <input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>Kata Sandi
            <input class="input" type="password" name="password" required>
        </label>
        <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="btn">Masuk</button>
    </form>
</div>
@endsection
