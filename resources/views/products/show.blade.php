@extends('layouts.public')

@section('title', $product->name . ' - PT ATMI Solo')

@section('extra_css')
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  <style>
    .product-detail-hero {
      padding: 3rem 0;
    }

    .product-detail-grid {
      display: grid;
      grid-template-columns: 1.2fr 1fr;
      gap: 3rem;
      align-items: start;
    }

    .product-image-container {
      background: linear-gradient(135deg, var(--ash-bg) 0%, var(--ash-pale) 100%);
      border-radius: var(--radius-lg);
      padding: 2rem;
      text-align: center;
      min-height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .product-image-container img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .product-image-container i {
      font-size: 4rem;
      color: var(--ash-light);
    }

    .product-details-info h1 {
      font-size: 2rem;
      font-weight: 700;
      color: var(--ash-dark);
      margin-bottom: 1rem;
      line-height: 1.3;
    }

    .product-meta {
      display: flex;
      gap: 2rem;
      margin-bottom: 2rem;
      padding-bottom: 2rem;
      border-bottom: 1px solid var(--border);
    }

    .product-meta-item {
      display: flex;
      flex-direction: column;
    }

    .product-meta-label {
      font-size: 0.85rem;
      color: var(--text-hint);
      font-weight: 600;
      text-transform: uppercase;
      margin-bottom: 0.4rem;
    }

    .product-meta-value {
      font-size: 1rem;
      color: var(--ash-dark);
      font-weight: 600;
    }

    .product-price {
      font-size: 2rem;
      font-weight: 700;
      color: var(--ash-dark);
      margin: 2rem 0;
    }

    .stock-badge {
      display: inline-block;
      padding: 0.5rem 1rem;
      border-radius: var(--radius-sm);
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 2rem;
    }

    .stock-badge.in-stock {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
    }

    .stock-badge.limited {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
    }

    .stock-badge.out-of-stock {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }

    .product-description {
      margin: 2rem 0;
      line-height: 1.8;
      color: var(--text-muted);
    }

    .product-actions {
      display: flex;
      gap: 1rem;
      margin: 2rem 0;
    }

    .btn-primary {
      flex: 1;
      padding: 1rem;
      background: var(--ash-dark);
      color: var(--white);
      border: none;
      border-radius: var(--radius-md);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      text-decoration: none;
      text-align: center;
    }

    .btn-primary:hover {
      background: var(--ash-mid);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(43, 58, 82, 0.15);
    }

    .btn-secondary {
      padding: 1rem 2rem;
      background: transparent;
      color: var(--ash-dark);
      border: 2px solid var(--ash-dark);
      border-radius: var(--radius-md);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      text-decoration: none;
    }

    .btn-secondary:hover {
      background: var(--ash-dark);
      color: var(--white);
    }

    .related-products {
      margin-top: 4rem;
      padding-top: 3rem;
      border-top: 1px solid var(--border);
    }

    @media (max-width: 768px) {
      .product-detail-grid {
        grid-template-columns: 1fr;
      }

      .product-details-info h1 {
        font-size: 1.5rem;
      }

      .product-price {
        font-size: 1.5rem;
      }

      .product-meta {
        flex-wrap: wrap;
        gap: 1rem;
      }

      .product-actions {
        flex-direction: column;
      }
    }
  </style>
@endsection

@section('content')

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <span class="hero-badge">DETAIL PRODUK</span>
    <h1 class="hero-title">{{ $product->name }}</h1>
  </div>
</section>

<!-- Product Detail -->
<section class="product-detail-hero">
  <div class="container">
    <div class="product-detail-grid">
      <!-- Product Image -->
      <div class="product-image-container">
        @if($product->image)
          <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
        @else
          <i class="fas fa-cube"></i>
        @endif
      </div>

      <!-- Product Information -->
      <div class="product-details-info">
        <h1>{{ $product->name }}</h1>

        <!-- Meta Information -->
        <div class="product-meta">
          <div class="product-meta-item">
            <span class="product-meta-label">SKU</span>
            <span class="product-meta-value">{{ $product->sku ?? '-' }}</span>
          </div>
          <div class="product-meta-item">
            <span class="product-meta-label">Kategori</span>
            <span class="product-meta-value">
              @if($product->category_id)
                <a href="{{ route('products.category', $product->categoryRelation->slug ?? '#') }}" style="color: var(--ash-accent); text-decoration: none;">
                  {{ $product->categoryRelation->name ?? 'Uncategorized' }}
                </a>
              @else
                -
              @endif
            </span>
          </div>
        </div>

        <!-- Price -->
        <div class="product-price">
          Rp {{ number_format($product->price, 0, ',', '.') }}
        </div>

        <!-- Stock Status -->
        @if($product->stock > 20)
          <div class="stock-badge in-stock">
            <i class="fas fa-check-circle"></i> Stok Tersedia ({{ $product->stock }} unit)
          </div>
        @elseif($product->stock > 0)
          <div class="stock-badge limited">
            <i class="fas fa-exclamation-triangle"></i> Stok Terbatas ({{ $product->stock }} unit)
          </div>
        @else
          <div class="stock-badge out-of-stock">
            <i class="fas fa-times-circle"></i> Stok Habis
          </div>
        @endif

        <!-- Description -->
        <div class="product-description">
          <h3 style="font-size: 1.1rem; color: var(--ash-dark); margin-bottom: 0.5rem;">Deskripsi Produk</h3>
          <p>{{ $product->description ?? $product->short_description ?? 'Tidak ada deskripsi' }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="product-actions">
          @if($product->stock > 0)
            <button class="btn-primary">
              <i class="fas fa-shopping-cart"></i> Hubungi Kami untuk Pesan
            </button>
          @else
            <button class="btn-primary" disabled style="opacity: 0.6; cursor: not-allowed;">
              Stok Habis
            </button>
          @endif
          <a href="{{ route('products.categories') }}" class="btn-secondary">
            Kembali ke Produk
          </a>
        </div>

        <!-- Contact Info -->
        <div style="background: var(--ash-bg); padding: 1.5rem; border-radius: var(--radius-md); margin-top: 2rem;">
          <h4 style="font-size: 0.95rem; color: var(--ash-dark); margin-bottom: 1rem;">
            <i class="fas fa-phone"></i> Hubungi Kami
          </h4>
          <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 0.5rem;">
            Untuk pemesanan atau konsultasi lebih lanjut:
          </p>
          <p style="font-weight: 600; color: var(--ash-dark);">
            (62-271) 714466 ext. 209/245
          </p>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
      <div class="related-products">
        <h2 class="section-title">Produk Terkait</h2>
        <div class="products-grid" style="margin-top: 2rem;">
          @foreach($relatedProducts as $relatedProduct)
            <div class="product-card">
              <div class="product-image">
                @if($relatedProduct->image)
                  <img src="{{ asset($relatedProduct->image) }}" alt="{{ $relatedProduct->name }}" class="has-image">
                @else
                  <i class="fas fa-cube"></i>
                @endif
              </div>
              <div class="product-info">
                <h3 class="product-name">{{ $relatedProduct->name }}</h3>
                <p class="product-desc">
                  {{ Str::limit($relatedProduct->short_description ?? $relatedProduct->description, 60) }}
                </p>
                <div class="product-price">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</div>
                <div class="product-actions">
                  <a href="{{ route('products.show', $relatedProduct->slug) }}" class="btn-small primary">
                    Lihat Detail
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>

@endsection
