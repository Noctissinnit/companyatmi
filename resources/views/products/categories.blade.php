@extends('layouts.public')

@section('title', 'Produk - ATMI')

@section('extra_css')
  <style>
    .hero-categories {
      background: linear-gradient(135deg, #2B3A52 0%, #3D5270 100%);
      padding: 100px 0;
      color: white;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .hero-categories::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
      background-size: 28px 28px;
    }
    .hero-categories .container { position: relative; z-index: 1; }
    .hero-categories h1 {
      font-size: 42px;
      font-weight: 600;
      margin-bottom: 12px;
    }
    .hero-categories p {
      font-size: 16px;
      color: rgba(200, 216, 236, 0.9);
      max-width: 500px;
      margin: 0 auto;
    }

    .categories-showcase {
      padding: 80px 0;
      background: white;
    }
    .categories-header {
      text-align: center;
      margin-bottom: 60px;
    }
    .categories-header .section-tag {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 1.8px;
      text-transform: uppercase;
      color: #4F6B8F;
      margin-bottom: 10px;
    }
    .categories-header h2 {
      font-size: 32px;
      font-weight: 600;
      color: #2B3A52;
      margin-bottom: 12px;
    }
    .categories-header p {
      font-size: 15px;
      color: #666;
    }

    .category-showcase-card {
      background: white;
      border: 1px solid #E5E9F0;
      border-radius: 14px;
      overflow: hidden;
      transition: all 0.3s;
      height: 100%;
      display: flex;
      flex-direction: column;
      cursor: pointer;
    }
    .category-showcase-card:hover {
      box-shadow: 0 16px 40px rgba(43, 58, 82, 0.15);
      transform: translateY(-8px);
      border-color: #4F6B8F;
    }
    .category-showcase-image {
      width: 100%;
      height: 220px;
      background: linear-gradient(135deg, #EEF3F9 0%, #C8D8EC 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }
    .category-showcase-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .category-showcase-image-placeholder {
      font-size: 64px;
      opacity: 0.3;
    }
    .category-showcase-content {
      padding: 28px 24px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .category-showcase-title {
      font-size: 18px;
      font-weight: 600;
      color: #2B3A52;
      margin-bottom: 8px;
    }
    .category-showcase-count {
      font-size: 12px;
      color: #999;
      margin-bottom: 12px;
    }
    .category-showcase-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: #4F6B8F;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.2s;
      align-self: flex-start;
    }
    .category-showcase-link:hover {
      gap: 12px;
      color: #2B3A52;
    }
    .category-showcase-link i {
      font-size: 12px;
    }

    @media (max-width: 768px) {
      .hero-categories h1 { font-size: 28px; }
      .categories-header h2 { font-size: 24px; }
      .category-showcase-card { min-height: 280px; }
    }
  </style>
@endsection

@section('content')

<!-- Hero Section -->
<section class="hero-categories">
  <div class="container">
    <h1>Kategori Produk Kami</h1>
    <p>Jelajahi berbagai solusi fabrikasi dan produk berkualitas tinggi dari PT ATMI Solo</p>
  </div>
</section>

<!-- Categories Showcase -->
<section class="categories-showcase">
  <div class="container">
    <div class="categories-header">
      <span class="section-tag">KOLEKSI LENGKAP</span>
      <h2>Pilih Kategori Produk</h2>
    </div>

    <div class="row g-4">
      @forelse($categoriesData as $category)
        <div class="col-md-4 col-sm-6">
          <a href="{{ route('products.category', $category->slug) }}" class="text-decoration-none">
            <div class="category-showcase-card">
              <div class="category-showcase-image">
                @if($category->image)
                  <img src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                @else
                  <div class="category-showcase-image-placeholder">
                    <i class="fas fa-box"></i>
                  </div>
                @endif
              </div>
              <div class="category-showcase-content">
                <div>
                  <h4 class="category-showcase-title">{{ $category->name }}</h4>
                  <p class="category-showcase-count">
                    <i class="fas fa-cube"></i> {{ $category->products_count }} produk
                  </p>
                </div>
                <span class="category-showcase-link">
                  Lihat Produk <i class="fas fa-arrow-right"></i>
                </span>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12">
          <div style="text-align: center; padding: 60px 20px;">
            <i class="fas fa-box" style="font-size: 48px; color: #ccc; margin-bottom: 20px; display: block;"></i>
            <p style="color: #999; font-size: 16px;">Belum ada produk tersedia</p>
          </div>
        </div>
      @endforelse
    </div>
  </div>
</section>

@endsection
