@extends('layout')
@section('isi')
<form method="post" action="{{ $daftar ? route('register') : route('login') }}" class="box" style="max-width:340px;margin:auto;display:grid;gap:10px">
@csrf
<h2>{{ $daftar ? 'Daftar' : 'Masuk' }}</h2>
@if($daftar)<input name="name" placeholder="Nama" value="{{ old('name') }}" required>@endif
<input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
<input type="password" name="password" placeholder="Kata sandi (min. 8)" required>
@if($daftar)<input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
@else<label><input type="checkbox" name="remember"> Ingat saya</label>@endif
<button>{{ $daftar ? 'Daftar' : 'Masuk' }}</button>
<a href="{{ $daftar ? route('login') : route('register') }}">{{ $daftar ? 'Sudah punya akun? Masuk' : 'Belum punya akun? Daftar' }}</a>
</form>
@endsection
