@extends('layouts.public')
@section('title', 'Home')
@section('content')
<section class="hero">
    <h1>Keanggunan untuk setiap hari</h1>
    <p>Koleksi pilihan dengan kualitas istimewa.</p>
    <a href="{{ route('produk') }}" class="btn">Lihat koleksi</a>
</section>
@endsection