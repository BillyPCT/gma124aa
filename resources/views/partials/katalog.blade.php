<div class="grid">
    @forelse ($products as $product)
        <div class="card">
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" style="width:100%;height:200px;object-fit:cover;border-radius:100px 100px 8px 8px">
            @endif
            <h3>{{ $product->name }}</h3>
            <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <small>{{ $product->category }}, {{ $product->qty > 0 ? 'tersedia' : 'habis' }}</small>
            <p>{{ $product->description }}</p>
        </div>
    @empty
        <p>Belum ada produk.</p>
    @endforelse
</div>