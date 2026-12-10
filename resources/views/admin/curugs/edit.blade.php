@extends('layouts.admin')
@section('title','Edit Curug')
@section('content')
<h1>Edit {{ $curug->name }}</h1>
<div class="card"><form method="POST" action="{{ route('admin.curugs.update',$curug) }}">@csrf @method('PUT') @include('admin.curugs._form')</form></div>

<div class="card">
    <h2>Foto Fasilitas</h2>
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.curugs.photos.store',$curug) }}" class="row">
        @csrf
        <input type="file" name="image" accept="image/*" required style="max-width:280px">
        <input class="input" style="max-width:260px" name="caption" placeholder="Keterangan (opsional)">
        <button class="btn">Unggah</button>
    </form>
    <div class="photo-grid" style="margin-top:16px">
        @foreach($curug->photos as $photo)
            <figure style="margin:0">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption }}">
                <form method="POST" action="{{ route('admin.curugs.photos.destroy',$photo) }}" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                </form>
            </figure>
        @endforeach
    </div>
</div>
@endsection
