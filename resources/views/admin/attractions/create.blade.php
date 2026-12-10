@extends('layouts.admin')
@section('title','Tambah Wahana')
@section('content')
<h1>Tambah Wahana</h1>
<div class="card"><form method="POST" action="{{ route('admin.attractions.store') }}">@csrf @include('admin.attractions._form')</form></div>
@endsection