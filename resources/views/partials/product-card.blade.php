<a href="{{ route('products.show', $product) }}" class="p-card">
    <div class="p-thumb-wrap">
        <img src="{{ $product->primaryImageUrl() }}" alt="Foto {{ $product->name }}" loading="lazy">
        <div class="p-thumb-badge">
            @if($product->stock <= 0)
                <span class="tag tag-dark">Stok Habis</span>
            @else
                <span class="tag tag-green">✓ Toko Terverifikasi</span>
            @endif
        </div>
    </div>
    <div class="p-body">
        <span class="tag tag-blue" style="align-self:flex-start">{{ $product->region->name ?? 'Kalimantan Selatan' }}</span>
        <h3 class="p-title">{{ $product->name }}</h3>
        <div class="p-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</div>
        <div class="p-meta">
            {{ $product->store->name ?? '-' }} • {{ $product->stock > 0 ? 'Stok ' . $product->stock : 'Habis' }}
        </div>
    </div>
</a>
