@extends('layouts.app')
@section('title','Jalur & Keselamatan')
@section('description','Informasi jalur menuju curug dan imbauan keselamatan wisata Damar Payung.')
@section('content')
<h1>Jalur & Keselamatan</h1>
@foreach(['jalur' => 'Informasi Jalur', 'imbauan' => 'Imbauan Keselamatan'] as $type => $label)
    <h2>{{ $label }}</h2>
    @forelse($groups[$type] ?? [] as $item)
        <div class="card"><h3>{{ $item->title }}</h3><p>{{ $item->content }}</p></div>
    @empty
        <p class="muted">Belum ada informasi.</p>
    @endforelse
@endforeach
@endsection
