@extends('layouts.dashboard')
@section('title', 'Produk')
@section('content')
<h1>Kelola produk</h1>
<p><a href="{{ route('dashboard.produk.create') }}" class="btn">Tambah produk</a></p>

<div class="grid">
    @forelse ($products as $product)
        <div class="card">
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="width:100%;height:180px;object-fit:cover;border-radius:100px 100px 8px 8px">
            @endif
            <h3>{{ $product->name }}</h3>
            <small>{{ $product->category }}, stok {{ $product->qty }}</small>
            <p><b>Rp {{ number_format($product->price, 0, ',', '.') }}</b></p>
            <p>{{ Str::limit($product->description, 70) }}</p>
            <a href="{{ route('dashboard.produk.edit', $product) }}" class="btn">Ubah</a>
            <form method="POST" action="{{ route('dashboard.produk.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn" style="background:#8c2f2f;color:#fff">Hapus</button>
            </form>
        </div>
    @empty
        <p>Belum ada produk. Klik "Tambah produk" untuk memulai.</p>
    @endforelse
</div>
@endsection