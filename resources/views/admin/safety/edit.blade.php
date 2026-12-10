@extends('layouts.admin')
@section('title','Edit Informasi')
@section('content')
<h1>Edit Informasi</h1>
<div class="card"><form method="POST" action="{{ route('admin.safety.update',$safetyInfo) }}">@csrf @method('PUT') @include('admin.safety._form')</form></div>
@endsection
