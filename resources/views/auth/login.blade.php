@extends('layouts.public')
@section('title', 'Masuk')
@section('content')
<form class="form" method="POST" action="{{ route('login') }}">
    @csrf
    <h2>Masuk</h2>
    @error('email') <p class="error">{{ $message }}</p> @enderror
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Password" required>
    <label><input type="checkbox" name="remember"> Ingat saya</label>
    <button class="btn">Masuk</button>
    <p>Belum punya akun? <a href="{{ route('register') }}"><b>Daftar</b></a></p>
</form>
@endsection