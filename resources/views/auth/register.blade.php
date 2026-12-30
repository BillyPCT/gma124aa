@extends('layouts.public')
@section('title', 'Daftar')
@section('content')
<form class="form" method="POST" action="{{ route('register') }}">
    @csrf
    <h2>Buat akun</h2>
    @foreach ($errors->all() as $error) <p class="error">{{ $error }}</p> @endforeach
    <input name="name" placeholder="Nama lengkap" value="{{ old('name') }}" required>
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Password (min. 8 karakter)" required>
    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
    <label><input type="checkbox" onchange="this.form.querySelectorAll('[name^=password]').forEach(i => i.type = this.checked ? 'text' : 'password')"> Tampilkan password</label>
    <button class="btn">Daftar</button>
    <p>Sudah punya akun? <a href="{{ route('login') }}"><b>Masuk</b></a></p>
</form>
@endsection