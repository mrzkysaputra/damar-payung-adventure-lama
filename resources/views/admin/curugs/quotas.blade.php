@extends('layouts.admin')
@section('title','Kuota '.$curug->name)
@section('content')
<p><a href="{{ route('admin.curugs.index') }}">← Daftar curug</a></p>
<h1>Kuota Harian · {{ $curug->name }}</h1>

<div class="card">
    <h2>Atur Kuota</h2>
    <p class="muted">Jika tanggal sudah punya kuota, nilainya diperbarui.</p>
    <form method="POST" action="{{ route('admin.curugs.quotas.store',$curug) }}" class="row">
        @csrf
        <input class="input" style="max-width:190px" type="date" name="date" min="{{ now()->toDateString() }}" value="{{ old('date') }}" required>
        <input class="input" style="max-width:170px" type="number" name="max_quota" min="1" max="5000" value="{{ old('max_quota',200) }}" required>
        <button class="btn">Simpan</button>
    </form>
</div>

<div class="card">
    <div class="table-scroll"><table>
        <tr><th>Tanggal</th><th>Kuota</th><th>Terpakai</th><th>Sisa</th><th>Aksi</th></tr>
        @forelse($quotas as $quota)
        <tr>
            <td>{{ $quota->date->format('d/m/Y') }}</td>
            <td>{{ $quota->max_quota }}</td>
            <td>{{ $quota->used }}</td>
            <td>{{ $quota->remaining }}</td>
            <td>
                <form method="POST" action="{{ route('admin.quotas.destroy',$quota) }}" onsubmit="return confirm('Hapus kuota ini?')">
                    @csrf @method('DELETE')<button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5">Belum ada kuota untuk tanggal mendatang.</td></tr>
        @endforelse
    </table></div>
    <div style="margin-top:16px">{{ $quotas->links() }}</div>
</div>
@endsection
