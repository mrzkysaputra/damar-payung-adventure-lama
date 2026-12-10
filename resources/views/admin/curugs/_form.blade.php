<label>Nama Curug
    <input class="input" name="name" value="{{ old('name', $curug->name ?? '') }}" required>
</label>
<label>Deskripsi
    <textarea class="input" rows="4" name="description">{{ old('description', $curug->description ?? '') }}</textarea>
</label>
<label>Fasilitas
    <textarea class="input" rows="3" name="facilities" placeholder="Toilet, mushola, parkir...">{{ old('facilities', $curug->facilities ?? '') }}</textarea>
</label>
<label>Harga Tiket per Orang (Rp)
    <input class="input" type="number" min="0" step="500" name="ticket_price" value="{{ old('ticket_price', $curug->ticket_price ?? 0) }}" required>
</label>
<label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $curug->is_active ?? true))> Aktif (tampil di website)</label>
<button class="btn">Simpan</button>
