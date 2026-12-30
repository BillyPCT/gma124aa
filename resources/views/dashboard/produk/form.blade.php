@extends('layouts.dashboard')
@section('title', $product->exists ? 'Ubah produk' : 'Tambah produk')
@section('content')
<style>select,textarea{width:100%;padding:12px;margin:8px 0;border:1px solid #bbb;border-radius:8px;font:inherit}</style>

<form class="form" method="POST" enctype="multipart/form-data"
      action="{{ $product->exists ? route('dashboard.produk.update', $product) : route('dashboard.produk.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <h2>{{ $product->exists ? 'Ubah produk' : 'Tambah produk' }}</h2>
    @foreach ($errors->all() as $error) <p class="error">{{ $error }}</p> @endforeach

    <input name="name" placeholder="Nama produk" value="{{ old('name', $product->name) }}" required>
    <input type="number" name="price" min="0" placeholder="Harga (Rp)" value="{{ old('price', $product->price) }}" required>
    <input type="number" name="qty" min="0" placeholder="Qty" value="{{ old('qty', $product->qty) }}" required>

    <select name="category" required>
        <option value="">Pilih kategori</option>
        @foreach (\App\Models\Product::CATEGORIES as $category)
            <option @selected(old('category', $product->category) === $category)>{{ $category }}</option>
        @endforeach
    </select>

    <textarea name="description" rows="4" placeholder="Deskripsi produk" required>{{ old('description', $product->description) }}</textarea>

    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
           onchange="const p = document.getElementById('preview'); if (this.files[0]) { p.src = URL.createObjectURL(this.files[0]); p.hidden = false }">
    <img id="preview" alt="Pratinjau" style="max-width:100%;border-radius:8px"
         @if ($product->image) src="{{ asset('storage/'.$product->image) }}" @else hidden @endif>

    <button class="btn">Simpan</button>
    <a href="{{ route('dashboard.produk.index') }}">Batal</a>
</form>
@endsection