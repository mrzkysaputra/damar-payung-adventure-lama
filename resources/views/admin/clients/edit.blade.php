@extends('layouts.admin')
@section('title','Edit Klien')
@section('content')
<h1>Edit Klien</h1>
<div class="card"><form method="POST" action="{{ route('admin.clients.update',$client) }}">@csrf @method('PUT') @include('admin.clients._form')</form></div>
@endsection