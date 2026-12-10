@extends('layouts.admin')
@section('title','Edit Wahana')
@section('content')
<h1>Edit {{ $attraction->name }}</h1>
<div class="card"><form method="POST" action="{{ route('admin.attractions.update',$attraction) }}">@csrf @method('PUT') @include('admin.attractions._form')</form></div>

<h2>Paket Wahana</h2>
@foreach($attraction->packages as $package)
<div class="card">
    <form method="POST" action="{{ route('admin.packages.update',$package) }}" class="row">
        @csrf @method('PUT')
        <input class="input" style="max-width:220px" name="name" value="{{ $package->name }}" required>
        <input class="input" style="max-width:150px" type="number" name="price" min="0" step="1000" value="{{ (int) $package->price }}" required>
        <input class="input" style="max-width:130px" name="duration" value="{{ $package->duration }}" placeholder="Durasi">
        <input class="input" style="max-width:260px" name="description" value="{{ $package->description }}" placeholder="Deskripsi">
        <button class="btn">Simpan</button>
    </form>
    <form method="POST" action="{{ route('admin.packages.destroy',$package) }}" onsubmit="return confirm('Hapus paket ini?')" style="margin-top:8px">
        @csrf @method('DELETE')<button class="btn btn-danger">Hapus Paket</button>
    </form>

    <h3>Foto Kegiatan</h3>
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.packages.photos.store',$package) }}" class="row">
        @csrf
        <input type="file" name="image" accept="image/*" required style="max-width:260px">
        <input class="input" style="max-width:240px" name="caption" placeholder="Keterangan (opsional)">
        <button class="btn btn-light">Unggah</button>
    </form>
    <div class="photo-grid" style="margin-top:12px">
        @foreach($package->photos as $photo)
            <figure style="margin:0">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption }}">
                <form method="POST" action="{{ route('admin.packages.photos.destroy',$photo) }}" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                </form>
            </figure>
        @endforeach
    </div>
</div>
@endforeach

<div class="card">
    <h3>Tambah Paket Baru</h3>
    <form method="POST" action="{{ route('admin.attractions.packages.store',$attraction) }}" class="row">
        @csrf
        <input class="input" style="max-width:220px" name="name" placeholder="Nama paket" required>
        <input class="input" style="max-width:150px" type="number" name="price" min="0" step="1000" placeholder="Harga" required>
        <input class="input" style="max-width:130px" name="duration" placeholder="Durasi">
        <input class="input" style="max-width:260px" name="description" placeholder="Deskripsi">
        <button class="btn">Tambah</button>
    </form>
</div>
@endsection