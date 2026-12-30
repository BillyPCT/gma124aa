@extends('layouts.dashboard')
@section('title', 'Beranda')
@section('content')
<h1>Selamat datang, {{ auth()->user()->name }}</h1>
<div class="grid">
    <div class="card"><h2>3</h2><p>Produk tersedia</p></div>
    <div class="card"><h2>0</h2><p>Pesanan Anda</p></div>
</div>
@endsection