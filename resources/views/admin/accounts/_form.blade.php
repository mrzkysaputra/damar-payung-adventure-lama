@php $err = fn ($f) => $errors->has($f) ? 'border-color:#B3261E;background:#FFFAF9' : ''; @endphp

<label>Nama
    <input class="input" style="{{ $err('name') }}" name="name" value="{{ old('name', $account->name ?? '') }}" required>
    @error('name')<span style="color:#B3261E;font-size:.8rem;font-weight:400">{{ $message }}</span>@enderror
</label>
<label>Email
    <input class="input" style="{{ $err('email') }}" type="email" name="email" value="{{ old('email', $account->email ?? '') }}" required>
    @error('email')<span style="color:#B3261E;font-size:.8rem;font-weight:400">{{ $message }}</span>@enderror
</label>
<label>Nomor HP (angka saja)
    <input class="input" style="{{ $err('phone') }}" name="phone" value="{{ old('phone', $account->phone ?? '') }}" placeholder="081234567890">
    @error('phone')<span style="color:#B3261E;font-size:.8rem;font-weight:400">{{ $message }}</span>@enderror
</label>
<label>Kata Sandi @isset($account)<small class="muted">(kosongkan jika tidak diganti)</small>@endisset
    <input class="input" style="{{ $err('password') }}" type="password" name="password" @empty($account) required @endempty>
    @error('password')<span style="color:#B3261E;font-size:.8rem;font-weight:400">{{ $message }}</span>@enderror
</label>
<label>Ulangi Kata Sandi
    <input class="input" type="password" name="password_confirmation">
</label>

<div class="row" style="justify-content:flex-end;margin-top:20px">
    <a class="btn btn-light" href="{{ route('admin.accounts.index') }}">Batal</a>
    <button class="btn">Simpan</button>
</div>
