@extends('layouts.admin')
@section('title','Tambah Informasi')
@section('content')
<h1>Tambah Informasi</h1>
<div class="card"><form method="POST" action="{{ route('admin.safety.store') }}">@csrf @include('admin.safety._form')</form></div>
@endsection
