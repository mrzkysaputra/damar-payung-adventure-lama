@extends('layouts.admin')
@section('title','Catat Transaksi Loket')
@section('content')
<h1>Catat Transaksi Loket</h1>
<div class="card">
    <form method="POST" action="{{ route('admin.transactions.store') }}">
        @csrf
        @include('admin.transactions._form')
    </form>
</div>
@endsection
