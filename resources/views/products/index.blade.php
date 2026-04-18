@extends('layouts.public')

@section('title', '{{ $category ? $category . " - Produk" : "Semua Produk" }} - ATMI')

@section('extra_css')
<style>
  :root {
    --ash-dark: #2B3A52;
    --ash-mid: #3D5270;
    --ash-accent: #4F6B8F;
    --ash-bg: #EEF3F9;
    --white: #FFFFFF;
    --text-main: #2B3A52;
    --text-muted: #999;
    --text-hint: #CCC;
    --border: #E5E9F0;
    --radius-sm: 6px;
    --radius-md: 10px;
  }

  .products-hero {
    background: linear-gradient(135deg, var(--ash-dark) 0%, var(--ash-mid) 100%);
    padding: 80px 0;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .products-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
    background-size: 28px 28px;
  }
  .products-hero .container { position: relative; z-index: 1; }
  .products-hero h1 {
    font-size: 42px;
    font-weight: 600;
    margin-bottom: 10px;
  }
  .products-hero p {
    font-size: 16px;
    opacity: 0.9;
  }

  .breadcrumb-wrapper {
    background: white;
    padding: 16px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
  }
  .breadcrumb-wrapper a {
    color: var(--ash-accent);
    text-decoration: none;
  }
  .breadcrumb-wrapper a:hover { text-decoration: underline; }

  .products-section {
    padding: 60px 0;
    background: white;
  }
  
  .products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 20px;
  }
  
  .products-info h2 {
    font-size: 24px;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 6px;
  }
  
  .products-info p {
    font-size: 13px;
    color: var(--text-muted);
  }

  .filters-section {
    margin-bottom: 40px;
  }
  
  .filter-label {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 12px;
    display: block;
  }
  
  .filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }
  
  .filter-btn {
    padding: 8px 16px;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    background: white;
    color: var(--text-muted);
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s;
    text-decoration: none;
  }
  
  .filter-btn:hover {
    border-color: var(--ash-accent);
    color: var(--ash-accent);
  }
  
  .filter-btn.active {
    background: var(--ash-dark);
    color: white;
    border-color: var(--ash-dark);
  }

  .product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 24px;
    margin-bottom: 50px;
  }

  .product-card {
    background: white;
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    overflow: hidden;
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
  }
  
  .product-card:hover {
    box-shadow: 0 12px 32px rgba(43, 58, 82, 0.12);
    transform: translateY(-6px);
    border-color: var(--ash-accent);
  }

  .product-image {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, var(--ash-bg) 0%, #C8D8EC 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
  }
  
  .product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
  }
  
  .product-card:hover .product-image img {
    transform: scale(1.08);
  }
  
  .product-image-placeholder {
    font-size: 48px;
    opacity: 0.2;
  }

  .product-info {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
  
  .product-category {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--ash-accent);
    margin-bottom: 8px;
  }
  
  .product-name {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 8px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  
  .product-description {
    font-size: 13px;
    color: var(--text-muted);
    line-height: 1.5;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex-grow: 1;
  }
  
  .product-price {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 12px;
  }
  
  .product-button {
    display: inline-block;
    width: 100%;
    padding: 10px;
    background: var(--ash-dark);
    color: white;
    text-decoration: none;
    text-align: center;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 500;
    transition: background 0.2s;
    border: none;
    cursor: pointer;
  }
  
  .product-button:hover {
    background: var(--ash-mid);
  }

  .pagination-wrapper {
    display: flex;
    justify-content: center;
    gap: 8px;
  }
  
  .pagination-wrapper a, .pagination-wrapper span {
    padding: 8px 12px;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    color: var(--ash-accent);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s;
  }
  
  .pagination-wrapper a:hover {
    border-color: var(--ash-accent);
    background: var(--ash-bg);
  }
  
  .pagination-wrapper .active span {
    background: var(--ash-dark);
    color: white;
    border-color: var(--ash-dark);
  }

  .empty-message {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
  }
  
  .empty-message i {
    font-size: 48px;
    color: #ccc;
    margin-bottom: 20px;
    display: block;
  }
  
  .empty-message p {
    color: var(--text-muted);
    font-size: 16px;
  }

  @media (max-width: 768px) {
    .products-hero h1 { font-size: 28px; }
    .product-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px; }
    .product-image { height: 160px; }
    .products-header { flex-direction: column; align-items: flex-start; }
  }
</style>
@endsection

@section('content')

<!-- Hero -->
<section class="products-hero">
  <div class="container">
    <h1>{{ $category ? ucfirst($category) : 'Semua Produk' }}</h1>
    <p>Koleksi lengkap produk berkualitas dari PT ATMI Solo</p>
  </div>
</section>

<!-- Breadcrumb -->
<div class="breadcrumb-wrapper">
  <div class="container">
    <a href="{{ route('home') }}">Beranda</a>
    / <a href="{{ route('products.categories') }}">Produk</a>
    @if($category)
      / <span>{{ ucfirst($category) }}</span>
    @endif
  </div>
</div>

<!-- Products Section -->
<section class="products-section">
  <div class="container">
    <div class="products-header">
      <div class="products-info">
        <h2>{{ $category ? ucfirst($category) : 'Semua Produk' }}</h2>
        <p>{{ $products->total() }} produk tersedia</p>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-section">
      <label class="filter-label">Kategori</label>
      <div class="filters">
        <a href="{{ route('products.categories') }}" class="filter-btn {{ !$category ? 'active' : '' }}">
          Semua Kategori
        </a>
        @foreach($categories as $cat)
          <a href="{{ route('products.category', str()->slug($cat)) }}" 
             class="filter-btn {{ $category && str()->slug($category) === str()->slug($cat) ? 'active' : '' }}">
            {{ $cat }}
          </a>
        @endforeach
      </div>
    </div>

    <!-- Product Grid -->
    <div class="product-grid">
      @forelse($products as $product)
        <div class="product-card">
          <div class="product-image">
            @if($product->image)
              <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            @else
              <div class="product-image-placeholder">
                <i class="fas fa-box"></i>
              </div>
            @endif
          </div>
          <div class="product-info">
            <div>
              @if($product->categoryRelation)
                <div class="product-category">{{ $product->categoryRelation->name }}</div>
              @endif
              <h3 class="product-name">{{ $product->name }}</h3>
              @if($product->short_description)
                <p class="product-description">{{ $product->short_description }}</p>
              @endif
            </div>
            @if($product->price)
              <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            @endif
            <a href="{{ route('products.show', $product->slug) }}" class="product-button">
              <i class="fas fa-eye"></i> Lihat Detail
            </a>
          </div>
        </div>
      @empty
        <div class="empty-message">
          <i class="fas fa-box"></i>
          <p>Tidak ada produk dalam kategori ini</p>
        </div>
      @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
      <div class="pagination-wrapper">
        {{ $products->links('pagination::bootstrap-4') }}
      </div>
    @endif
  </div>
</section>

@endsection
