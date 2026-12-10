@extends('layouts.admin')
@section('title','Tambah Klien')
@section('content')
<h1>Tambah Klien</h1>
<div class="card"><form method="POST" action="{{ route('admin.clients.store') }}">@csrf @include('admin.clients._form')</form></div>
@endsection