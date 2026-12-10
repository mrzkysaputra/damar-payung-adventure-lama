<label>Nama Klien
    <input class="input" name="name" value="{{ old('name', $client->name ?? '') }}" required>
</label>
<label>Jenis
    <select name="type">
        <option value="">Pilih jenis</option>
        @foreach(['instansi','perusahaan','komunitas','sekolah'] as $type)
            <option value="{{ $type }}" @selected(old('type', $client->type ?? '') === $type)>{{ ucfirst($type) }}</option>
        @endforeach
    </select>
</label>
<label>Keterangan
    <textarea class="input" rows="3" name="description">{{ old('description', $client->description ?? '') }}</textarea>
</label>
<button class="btn">Simpan</button>