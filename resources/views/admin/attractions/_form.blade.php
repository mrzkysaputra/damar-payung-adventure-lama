<label>Nama Wahana
    <input class="input" name="name" value="{{ old('name', $attraction->name ?? '') }}" required>
</label>
<label>Deskripsi
    <textarea class="input" rows="4" name="description">{{ old('description', $attraction->description ?? '') }}</textarea>
</label>
<label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $attraction->is_active ?? true))> Aktif (tampil di website)</label>

@empty($attraction)
    <h3>Paket Pertama</h3>
    <p class="muted">Setiap wahana wajib punya minimal satu paket. Paket lain dapat ditambah setelah wahana dibuat.</p>
    <label>Nama Paket
        <input class="input" name="package_name" value="{{ old('package_name') }}" required>
    </label>
    <label>Harga Paket (Rp)
        <input class="input" type="number" min="0" step="1000" name="package_price" value="{{ old('package_price') }}" required>
    </label>
@endempty
<button class="btn">Simpan</button>