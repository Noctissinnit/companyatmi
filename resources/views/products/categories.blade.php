@extends('layouts.public')

@section('title', 'Kategori Produk - PT ATMI Solo')

@section('extra_css')
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@endsection

@section('content')

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <span class="hero-badge">KATEGORI PRODUK</span>
    <h1 class="hero-title">Jelajahi Kategori Produk Kami</h1>
    <p class="hero-subtitle">
      Temukan semua solusi fabrikasi dan produk berkualitas tinggi yang kami tawarkan
    </p>
  </div>
</section>

<!-- Categories Grid -->
<section>
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Semua Kategori Produk</h2>
      <p class="section-subtitle">
        Kami menyediakan berbagai solusi untuk memenuhi kebutuhan industri Anda
      </p>
    </div>

    @if($categoriesData->isNotEmpty())
      <div class="categories-grid">
        @foreach($categoriesData as $category)
          <div class="category-card">
            <div class="category-card-image">
              @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
              @else
                <i class="fas fa-cube"></i>
              @endif
            </div>
            <div class="category-card-body">
              <h3 class="category-card-title">{{ $category->name }}</h3>
              <p class="category-card-desc">{{ $category->description }}</p>
              <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                <span style="font-size: 0.85rem; color: var(--text-hint); font-weight: 600;">
                  {{ $category->products_count }} Produk
                </span>
                <a href="{{ route('products.category', $category->slug) }}" class="category-card-link">
                  Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div style="text-align: center; padding: 3rem 0;">
        <p style="color: var(--text-muted); font-size: 1rem;">Belum ada kategori produk.</p>
      </div>
    @endif
  </div>
</section>

@endsection
