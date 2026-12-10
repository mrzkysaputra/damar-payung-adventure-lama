<label>Judul
    <input class="input" name="title" value="{{ old('title', $safetyInfo->title ?? '') }}" required>
</label>
<label>Jenis
    <select name="type" required>
        @foreach(['jalur' => 'Informasi jalur', 'imbauan' => 'Imbauan keselamatan'] as $value => $label)
            <option value="{{ $value }}" @selected(old('type', $safetyInfo->type ?? 'imbauan') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</label>
<label>Isi
    <textarea class="input" rows="5" name="content" required>{{ old('content', $safetyInfo->content ?? '') }}</textarea>
</label>
<button class="btn">Simpan</button>
