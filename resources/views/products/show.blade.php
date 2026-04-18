@extends('layouts.public')

@section('title', $product->name . ' - ATMI')

@section('extra_css')
<style>
  .breadcrumb-section {
    background: var(--ash-bg);
    padding: 12px 0;
  }

  .breadcrumb-custom {
    display: flex;
    gap: 8px;
    font-size: 13px;
    color: var(--text-muted);
  }

  .breadcrumb-custom a {
    color: var(--ash-accent);
    text-decoration: none;
  }

  .breadcrumb-custom a:hover {
    text-decoration: underline;
  }

  .product-hero {
    padding: 40px 0;
  }

  .product-hero .row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: start;
  }

  .product-image-wrap {
    background: var(--ash-bg);
    border-radius: var(--radius-lg);
    padding: 20px;
    text-align: center;
  }

  .product-image-main {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    border-radius: var(--radius-md);
  }

  .product-image-main.no-image {
    font-size: 100px;
    color: var(--text-hint);
    opacity: 0.3;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .product-details h1 {
    font-size: 32px;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 10px;
  }

  .product-meta {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
  }

  .meta-item {
    display: flex;
    flex-direction: column;
  }

  .meta-label {
    font-size: 11px;
    font-weight: 500;
    color: var(--text-hint);
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 3px;
  }

  .meta-value {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-main);
  }

  .price-section {
    margin-bottom: 24px;
  }

  .price-main {
    font-size: 36px;
    font-weight: 600;
    color: var(--ash-dark);
    margin-bottom: 8px;
  }

  .price-original {
    font-size: 18px;
    color: var(--text-muted);
    text-decoration: line-through;
    margin-right: 12px;
  }

  .price-save {
    font-size: 14px;
    color: #DC2626;
    font-weight: 600;
  }

  .status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: var(--radius-sm);
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 12px;
  }

  .status-in-stock {
    background: rgba(34, 197, 94, 0.1);
    color: #22c55e;
  }

  .status-low-stock {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
  }

  .status-out-stock {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
  }

  .description-section {
    margin-bottom: 30px;
  }

  .description-title {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 12px;
  }

  .description-text {
    font-size: 14px;
    color: var(--text-muted);
    line-height: 1.6;
  }

  .action-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
  }

  .btn-large {
    flex: 1;
    padding: 14px 20px;
    border-radius: var(--radius-sm);
    border: none;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: all 0.2s;
    text-decoration: none;
    text-align: center;
  }

  .btn-primary-lg {
    background: var(--ash-dark);
    color: white;
  }

  .btn-primary-lg:hover {
    background: var(--ash-mid);
  }

  .btn-secondary-lg {
    background: var(--ash-bg);
    color: var(--ash-accent);
    border: 1px solid var(--border);
  }

  .btn-secondary-lg:hover {
    border-color: var(--ash-accent);
  }

  .related-section {
    background: var(--ash-bg);
    border-radius: var(--radius-lg);
    padding: 40px 20px;
    margin-top: 60px;
  }

  .section-title {
    font-size: 24px;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 30px;
    text-align: center;
  }

  .related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
  }

  .related-card {
    background: white;
    border-radius: var(--radius-md);
    overflow: hidden;
    border: 1px solid var(--border);
    transition: all 0.2s;
  }

  .related-card:hover {
    box-shadow: 0 8px 16px rgba(43, 58, 82, 0.1);
    transform: translateY(-2px);
  }

  .related-image {
    width: 100%;
    height: 150px;
    background: var(--ash-bg);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .related-body {
    padding: 12px;
  }

  .related-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 8px;
  }

  .related-price {
    font-size: 14px;
    font-weight: 600;
    color: var(--ash-dark);
  }

  @media (max-width: 768px) {
    .product-hero .row {
      grid-template-columns: 1fr;
      gap: 30px;
    }

    .product-details h1 {
      font-size: 24px;
    }

    .price-main {
      font-size: 28px;
    }

    .action-buttons {
      flex-direction: column;
    }
  }
</style>
@endsection

@section('content')

<!-- Breadcrumb -->
<section class="breadcrumb-section">
  <div class="container">
    <div class="breadcrumb-custom">
      <a href="{{ route('home') }}">Beranda</a>
      <span>/</span>
      <a href="{{ route('products.categories') }}">Produk</a>
      <span>/</span>
      @if ($product->categoryRelation)
        <a href="{{ route('products.category', $product->categoryRelation->slug) }}">{{ $product->categoryRelation->name }}</a>
        <span>/</span>
      @endif
      <span>{{ $product->name }}</span>
    </div>
  </div>
</section>

<!-- Product Hero -->
<section class="product-hero">
  <div class="container">
    <div class="row">
      
      {{-- Image --}}
      <div>
        <div class="product-image-wrap">
          @if ($product->image)
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="product-image-main">
          @else
            <div class="product-image-main no-image">
              <i class="fas fa-box"></i>
            </div>
          @endif
        </div>
      </div>

      {{-- Details --}}
      <div class="product-details">
        
        {{-- Category & Status --}}
        @if ($product->category)
          <div style="margin-bottom: 8px;">
            <span style="font-size: 12px; color: var(--ash-accent); font-weight: 600; text-transform: uppercase;">{{ $product->category }}</span>
          </div>
        @endif

        <h1>{{ $product->name }}</h1>

        {{-- Meta Info --}}
        <div class="product-meta">
          <div class="meta-item">
            <span class="meta-label">Stock</span>
            <span class="meta-value">{{ $product->stock }} Unit</span>
          </div>
          <div class="meta-item">
            <span class="meta-label">SKU</span>
            <span class="meta-value">{{ $product->sku ?? '-' }}</span>
          </div>
          <div class="meta-item">
            <span class="meta-label">Dilihat</span>
            <span class="meta-value">{{ $product->views }} kali</span>
          </div>
        </div>

        {{-- Stock Status --}}
        @if ($product->stock > 20)
          <div class="status-badge status-in-stock">
            <i class="fas fa-check-circle"></i> Stok Tersedia
          </div>
        @elseif ($product->stock > 0)
          <div class="status-badge status-low-stock">
            <i class="fas fa-exclamation-circle"></i> Stok Terbatas ({{ $product->stock }} tersisa)
          </div>
        @else
          <div class="status-badge status-out-stock">
            <i class="fas fa-times-circle"></i> Habis Terjual
          </div>
        @endif

        {{-- Price --}}
        <div class="price-section">
          <div class="price-main">
            Rp {{ number_format($product->price, 0, ',', '.') }}
          </div>
          @if ($product->cost)
            <div>
              <span class="price-original">Rp {{ number_format($product->cost, 0, ',', '.') }}</span>
              <span class="price-save">Hemat Rp {{ number_format($product->price - $product->cost, 0, ',', '.') }}</span>
            </div>
          @endif
        </div>

        {{-- Description --}}
        @if ($product->short_description)
          <div class="description-section">
            <div class="description-title">Deskripsi Singkat</div>
            <div class="description-text">{{ $product->short_description }}</div>
          </div>
        @endif

        {{-- Actions --}}
        <div class="action-buttons">
          @if ($product->stock > 0)
            <button class="btn-large btn-primary-lg" onclick="alert('Fitur pembelian akan segera hadir!')">
              <i class="fas fa-shopping-cart"></i> Pesan Sekarang
            </button>
          @else
            <button class="btn-large btn-primary-lg" disabled style="opacity: 0.5; cursor: not-allowed;">
              <i class="fas fa-times"></i> Habis Terjual
            </button>
          @endif
          <button class="btn-large btn-secondary-lg" onclick="alert('Fitur wishlist akan segera hadir!')">
            <i class="fas fa-heart"></i> Simpan
          </button>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- Full Description -->
@if ($product->description)
<section style="padding: 40px 0; border-top: 1px solid var(--border);">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <h2 class="section-title">Deskripsi Lengkap</h2>
        <div style="color: var(--text-muted); line-height: 1.8; font-size: 14px;">
          {!! nl2br(e($product->description)) !!}
        </div>
      </div>
    </div>
  </div>
</section>
@endif

<!-- Related Products -->
@if ($relatedProducts->count() > 0)
<section class="related-section">
  <div class="container">
    <h2 class="section-title">Produk Terkait</h2>
    <div class="related-grid">
      @foreach ($relatedProducts as $related)
        <a href="{{ route('products.show', $related->slug) }}" class="related-card" style="text-decoration: none;">
          <div class="related-image">
            @if ($related->image)
              <img src="{{ asset($related->image) }}" alt="{{ $related->name }}">
            @else
              <i class="fas fa-package" style="font-size: 48px; color: var(--text-hint); opacity: 0.3;"></i>
            @endif
          </div>
          <div class="related-body">
            <div class="related-name">{{ $related->name }}</div>
            <div class="related-price">Rp {{ number_format($related->price, 0, ',', '.') }}</div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

@endsection
