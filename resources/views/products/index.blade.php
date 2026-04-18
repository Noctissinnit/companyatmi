@extends('layouts.public')

@section('title', (isset($category) && $category ? $category . ' - Produk' : 'Semua Produk') . ' - PT ATMI Solo')

@section('extra_css')
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  <style>
    .products-filters {
      display: flex;
      gap: 1rem;
      margin-bottom: 2rem;
      flex-wrap: wrap;
      padding-bottom: 2rem;
      border-bottom: 1px solid var(--border);
    }

    .filter-btn {
      padding: 0.5rem 1.2rem;
      border: 1px solid var(--border);
      background: var(--white);
      color: var(--text-muted);
      border-radius: var(--radius-sm);
      cursor: pointer;
      font-size: 0.9rem;
      font-weight: 500;
      transition: all 0.2s ease;
      text-decoration: none;
    }

    .filter-btn:hover {
      border-color: var(--ash-accent);
      color: var(--ash-accent);
    }

    .filter-btn.active {
      background: var(--ash-dark);
      color: var(--white);
      border-color: var(--ash-dark);
    }

    .pagination {
      display: flex;
      justify-content: center;
      gap: 0.5rem;
      margin-top: 3rem;
    }

    .pagination a, .pagination span {
      padding: 0.6rem 0.9rem;
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      text-decoration: none;
      color: var(--text-muted);
      font-size: 0.9rem;
      transition: all 0.2s ease;
    }

    .pagination a:hover {
      border-color: var(--ash-accent);
      color: var(--ash-accent);
    }

    .pagination .active span {
      background: var(--ash-dark);
      color: var(--white);
      border-color: var(--ash-dark);
    }
  </style>
@endsection

@section('content')

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <span class="hero-badge">PRODUK</span>
    <h1 class="hero-title">
      @if(isset($category) && $category)
        Produk {{ $category }}
      @else
        Semua Produk Kami
      @endif
    </h1>
    <p class="hero-subtitle">
      Jelajahi koleksi lengkap solusi fabrikasi berkualitas tinggi
    </p>
  </div>
</section>

<!-- Products Section -->
<section>
  <div class="container">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
      <div>
        <h2 class="section-title" style="margin-bottom: 0.5rem;">
          @if(isset($category) && $category)
            {{ $category }}
          @else
            Semua Produk
          @endif
        </h2>
        <p style="color: var(--text-muted);">
          @if($products->total())
            Menampilkan {{ $products->from() }} - {{ $products->to() }} dari {{ $products->total() }} produk
          @else
            Tidak ada produk tersedia
          @endif
        </p>
      </div>
    </div>

    <!-- Products Grid -->
    @if($products->isNotEmpty())
      <div class="products-grid">
        @foreach($products as $product)
          <div class="product-card">
            <div class="product-image">
              @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="has-image">
              @else
                <i class="fas fa-cube"></i>
              @endif
              @if($product->stock <= 5 && $product->stock > 0)
                <span class="product-badge" style="background: var(--warning);">Terbatas</span>
              @elseif($product->stock <= 0)
                <span class="product-badge" style="background: var(--danger);">Habis</span>
              @endif
            </div>
            <div class="product-info">
              <h3 class="product-name">{{ $product->name }}</h3>
              <p class="product-desc">
                {{ Str::limit($product->short_description ?? $product->description, 80) }}
              </p>
              <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
              <div class="product-actions">
                <a href="{{ route('products.show', $product->slug) }}" class="btn-small primary">
                  Lihat Detail
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Pagination -->
      @if($products->hasPages())
        <div style="display: flex; justify-content: center; margin-top: 3rem;">
          {{ $products->links() }}
        </div>
      @endif
    @else
      <div style="text-align: center; padding: 3rem 0;">
        <i class="fas fa-box" style="font-size: 3rem; color: var(--text-hint); margin-bottom: 1rem; display: block;"></i>
        <p style="color: var(--text-muted); font-size: 1rem;">Tidak ada produk tersedia dalam kategori ini.</p>
      </div>
    @endif
  </div>
</section>

@endsection
