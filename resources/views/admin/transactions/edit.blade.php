@extends('layouts.admin')
@section('title','Edit Transaksi')
@section('content')
<h1>Edit Transaksi</h1>
<div class="card">
    <form method="POST" action="{{ route('admin.transactions.update',$transaction) }}">
        @csrf @method('PUT')
        @include('admin.transactions._form')
    </form>
</div>
@endsection
