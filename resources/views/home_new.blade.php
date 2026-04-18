@extends('layouts.public')

@section('title', 'Beranda - PT ATMI Solo')

@section('extra_css')
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@endsection

@section('content')

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- HERO SECTION                                                        -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="hero-section">
  <div class="container">
    <span class="hero-badge">WELCOME TO ATMI SOLO</span>
    <h1 class="hero-title">Solusi Fabrikasi <br> Precision Parts & Machinery</h1>
    <p class="hero-subtitle">
      PT ATMI Solo adalah perusahaan fabrikasi dengan spesialisasi dalam precision parts, 
      machinery manufacturing, dan sheet metal fabrication berkualitas tinggi.
    </p>
    <div class="hero-actions">
      <a href="{{ route('products.categories') }}" class="btn-primary">Lihat Produk</a>
      <a href="#about" class="btn-secondary">Tentang Kami</a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- CATEGORIES SECTION                                                  -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section id="categories">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Kategori Produk</h2>
      <p class="section-subtitle">
        Kami menyediakan berbagai solusi fabrikasi untuk kebutuhan industri Anda
      </p>
    </div>

    @if($categories->isNotEmpty())
      <div class="categories-grid">
        @foreach($categories as $category)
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
              <a href="{{ route('products.category', $category->slug) }}" class="category-card-link">
                Lihat Produk <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- ABOUT SECTION                                                       -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="about-section" id="about">
  <div class="container">
    <div class="about-content">
      <div class="about-image">
        <i class="fas fa-industry"></i>
      </div>
      <div class="about-text">
        <h2 class="section-title">Tentang PT ATMI Solo</h2>
        <p>
          PT ATMI Solo adalah bagian dari ATMI Group yang bergerak dalam bidang fabrikasi komponen 
          presisi, machinery, dan sheet metal fabrication. Kami berdiri sebagai pendukung pendidikan 
          Politeknik ATMI Surakarta sekaligus menjadi tempat pelatihan praktis bagi mahasiswa.
        </p>
        <p>
          Dengan pengalaman bertahun-tahun, kami telah membangun reputasi sebagai penyedia solusi 
          fabrikasi berkualitas tinggi yang dapat diandalkan oleh berbagai industri.
        </p>
        
        <h4 class="mt-3 mb-2">Keunggulan Kami:</h4>
        <ul>
          <li>Teknologi fabrikasi terkini dan modern</li>
          <li>Tim profesional berpengalaman puluhan tahun</li>
          <li>Jaminan kualitas sesuai standar industri internasional</li>
          <li>Layanan purna jual yang responsif dan terpercaya</li>
          <li>Kapasitas produksi yang dapat disesuaikan dengan kebutuhan</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- FEATURE HIGHLIGHT SECTION                                           -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section>
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Kapasitas Produksi</h2>
      <p class="section-subtitle">
        Kami menawarkan berbagai layanan dan kapasitas untuk memenuhi kebutuhan industri Anda
      </p>
    </div>

    <div class="categories-grid">
      <div class="category-card">
        <div class="category-card-image" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
          <i class="fas fa-wrench" style="color: white; font-size: 2rem;"></i>
        </div>
        <div class="category-card-body">
          <h3 class="category-card-title">Precision Parts Manufacturing</h3>
          <p class="category-card-desc">Komponen presisi tinggi dengan toleransi ketat untuk berbagai aplikasi industri.</p>
        </div>
      </div>

      <div class="category-card">
        <div class="category-card-image" style="background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);">
          <i class="fas fa-cogs" style="color: white; font-size: 2rem;"></i>
        </div>
        <div class="category-card-body">
          <h3 class="category-card-title">Machinery Manufacturing</h3>
          <p class="category-card-desc">Perancanaan dan manufaktur mesin custom sesuai spesifikasi dan kebutuhan klien.</p>
        </div>
      </div>

      <div class="category-card">
        <div class="category-card-image" style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);">
          <i class="fas fa-shield-alt" style="color: white; font-size: 2rem;"></i>
        </div>
        <div class="category-card-body">
          <h3 class="category-card-title">Sheet Metal Fabrication</h3>
          <p class="category-card-desc">Layanan fabrikasi sheet metal dengan hasil yang presisi dan finish berkualitas.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- CONTACT SECTION                                                     -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section style="background: var(--ash-bg);" id="kontak">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Hubungi Kami</h2>
      <p class="section-subtitle">
        Kami siap membantu Anda. Hubungi kami untuk konsultasi dan penawaran terbaik.
      </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
      <!-- Address -->
      <div style="padding: 2rem; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border); text-align: center;">
        <i class="fas fa-map-marker-alt" style="font-size: 2rem; color: var(--ash-dark); margin-bottom: 1rem;"></i>
        <h4 style="font-size: 1rem; color: var(--ash-dark); margin-bottom: 0.5rem;">Alamat</h4>
        <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
          Jl. Adisucipto/Jl. Mojo No. 1<br>
          Karangasem, Laweyan, Surakarta 57145<br>
          Jawa Tengah, Indonesia
        </p>
      </div>

      <!-- Phone -->
      <div style="padding: 2rem; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border); text-align: center;">
        <i class="fas fa-phone" style="font-size: 2rem; color: var(--ash-dark); margin-bottom: 1rem;"></i>
        <h4 style="font-size: 1rem; color: var(--ash-dark); margin-bottom: 0.5rem;">Telepon</h4>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          <strong>(62-271) 714466</strong><br>
          ext. 209/245
        </p>
      </div>

      <!-- Email -->
      <div style="padding: 2rem; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border); text-align: center;">
        <i class="fas fa-envelope" style="font-size: 2rem; color: var(--ash-dark); margin-bottom: 1rem;"></i>
        <h4 style="font-size: 1rem; color: var(--ash-dark); margin-bottom: 0.5rem;">Email</h4>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          <a href="mailto:marketing@atmi.co.id" style="color: var(--ash-accent); text-decoration: none;">marketing@atmi.co.id</a><br>
          <a href="mailto:marketing@atmisolo.co.id" style="color: var(--ash-accent); text-decoration: none;">marketing@atmisolo.co.id</a>
        </p>
      </div>
    </div>
  </div>
</section>

@endsection

@section('footer')
  <footer>
    <div class="container">
      <div class="footer-content">
        <!-- Company Info -->
        <div class="footer-section">
          <h4>PT ATMI Solo</h4>
          <p>Perusahaan fabrikasi yang berdedikasi dalam precision parts, machinery, dan sheet metal fabrication berkualitas tinggi.</p>
          <div class="footer-social">
            <a href="https://www.instagram.com/atmisolo/" class="social-icon" target="_blank" title="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.youtube.com/channel/UCWnoYPyIiVh9qP48jYgqVFg" class="social-icon" target="_blank" title="YouTube">
              <i class="fab fa-youtube"></i>
            </a>
          </div>
        </div>

        <!-- Product Categories -->
        <div class="footer-section">
          <h4>Kategori Produk</h4>
          <ul class="footer-links">
            @foreach($categories as $category)
              <li><a href="{{ route('products.category', $category->slug) }}">{{ $category->name }}</a></li>
            @endforeach
          </ul>
        </div>

        <!-- Quick Links -->
        <div class="footer-section">
          <h4>Tautan Cepat</h4>
          <ul class="footer-links">
            <li><a href="/">Beranda</a></li>
            <li><a href="#about">Tentang Kami</a></li>
            <li><a href="{{ route('products.categories') }}">Produk</a></li>
            <li><a href="#kontak">Hubungi Kami</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="footer-section">
          <h4>Hubungi Kami</h4>
          <p>
            <strong>Telepon:</strong><br>
            (62-271) 714466 ext. 209/245
          </p>
          <p style="margin-top: 1rem;">
            <strong>Email:</strong><br>
            <a href="mailto:marketing@atmi.co.id">marketing@atmi.co.id</a>
          </p>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; Copyright 2026 <strong>PT ATMI Solo</strong>. All rights reserved.</p>
      </div>
    </div>
  </footer>
@endsection
