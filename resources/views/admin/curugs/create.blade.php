@extends('layouts.admin')
@section('title','Tambah Curug')
@section('content')
<h1>Tambah Curug</h1>
<div class="card"><form method="POST" action="{{ route('admin.curugs.store') }}">@csrf @include('admin.curugs._form')</form></div>
@endsection
