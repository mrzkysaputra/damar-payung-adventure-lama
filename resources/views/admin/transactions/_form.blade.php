@php($itemType = old('item_type', isset($transaction) ? ($transaction->attraction_package_id ? 'paket' : 'tiket') : 'paket'))

<label>Tanggal Transaksi
    <input class="input" type="date" name="transaction_date" max="{{ now()->toDateString() }}"
           value="{{ old('transaction_date', isset($transaction) ? $transaction->transaction_date->toDateString() : now()->toDateString()) }}" required>
</label>

<label>Jenis Transaksi
    <select class="input" name="item_type" id="item_type" required>
        <option value="paket" @selected($itemType==='paket')>Paket Wahana</option>
        <option value="tiket" @selected($itemType==='tiket')>Tiket Curug</option>
    </select>
</label>

<label id="box_paket">Paket Wahana
    <select class="input" name="attraction_package_id">
        <option value="">Pilih paket</option>
        @foreach($packages as $package)
            <option value="{{ $package->id }}" @selected(old('attraction_package_id', $transaction->attraction_package_id ?? null) == $package->id)>
                {{ $package->attraction->name ?? '' }} - {{ $package->name }} (Rp{{ number_format($package->price,0,',','.') }})
            </option>
        @endforeach
    </select>
</label>

<label id="box_tiket">Curug
    <select class="input" name="curug_id">
        <option value="">Pilih curug</option>
        @foreach($curugs as $curug)
            <option value="{{ $curug->id }}" @selected(old('curug_id', $transaction->curug_id ?? null) == $curug->id)>
                {{ $curug->name }} (Rp{{ number_format($curug->ticket_price,0,',','.') }})
            </option>
        @endforeach
    </select>
</label>

<label>Jumlah Pengunjung
    <input class="input" type="number" min="1" name="visitor_count"
           value="{{ old('visitor_count', $transaction->visitor_count ?? 1) }}" required>
</label>

<p>Nilai transaksi dihitung otomatis: jumlah pengunjung × harga.</p>
<button class="btn">Simpan</button>

<script>
    (function () {
        const select = document.getElementById('item_type');
        const paket = document.getElementById('box_paket');
        const tiket = document.getElementById('box_tiket');
        function toggle() {
            paket.style.display = select.value === 'paket' ? '' : 'none';
            tiket.style.display = select.value === 'tiket' ? '' : 'none';
        }
        select.addEventListener('change', toggle);
        toggle();
    })();
</script>
