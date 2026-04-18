@extends('layouts.public')

@section('title', 'Beranda - ATMI')

@section('extra_css')
  <style>
    :root {
      --ash-dark: #2B3A52;
      --ash-mid: #3D5270;
      --ash-accent: #4F6B8F;
      --ash-light: #7A9BBF;
      --ash-pale: #C8D8EC;
      --ash-bg: #EEF3F9;
      --text-main: #2B3A52;
      --text-muted: #666;
      --border: #E5E9F0;
      --white: #fff;
      --radius-sm: 6px;
      --radius-md: 10px;
      --radius-lg: 14px;
    }

    /* ── Hero ── */
    .hero-section {
      background: linear-gradient(135deg, var(--ash-dark) 0%, var(--ash-mid) 100%);
      padding: 120px 0 100px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .hero-section::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, rgba(255,255,255,0.06) 1px, transparent 1px);
      background-size: 28px 28px;
    }
    .hero-section::after {
      content: '';
      position: absolute;
      bottom: -100px;
      left: -80px;
      width: 300px;
      height: 300px;
      border-radius: 50%;
      border: 1px solid rgba(255,255,255,0.06);
    }
    .hero-section .container { position: relative; z-index: 1; }

    .hero-badge {
      display: inline-block;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.18);
      color: var(--ash-pale);
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      padding: 6px 16px;
      border-radius: 999px;
      margin-bottom: 22px;
    }
    .hero-section h1 {
      font-size: 48px;
      font-weight: 600;
      color: var(--white);
      line-height: 1.2;
      margin-bottom: 18px;
    }
    .hero-section h1 span { color: var(--ash-pale); }
    .hero-section p {
      font-size: 17px;
      color: rgba(200, 216, 236, 0.85);
      margin-bottom: 36px;
      max-width: 540px;
      margin-left: auto;
      margin-right: auto;
    }
    .hero-buttons { margin-bottom: 40px; }
    .btn-hero-primary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--white);
      color: var(--ash-dark);
      font-size: 14px;
      font-weight: 600;
      padding: 12px 32px;
      border-radius: var(--radius-sm);
      text-decoration: none;
      border: none;
      cursor: pointer;
      font-family: 'DM Sans', sans-serif;
      transition: all 0.25s;
      margin-right: 10px;
    }
    .btn-hero-primary:hover { background: var(--ash-bg); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }

    .btn-hero-outline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: transparent;
      color: var(--white);
      font-size: 14px;
      font-weight: 500;
      padding: 11px 32px;
      border-radius: var(--radius-sm);
      text-decoration: none;
      border: 1.5px solid rgba(255,255,255,0.35);
      cursor: pointer;
      font-family: 'DM Sans', sans-serif;
      transition: all 0.25s;
    }
    .btn-hero-outline:hover { border-color: rgba(255,255,255,0.7); background: rgba(255,255,255,0.08); }

    /* ── Categories Section ── */
    .categories-section {
      padding: 80px 0;
      background: var(--white);
    }
    .section-header {
      text-align: center;
      margin-bottom: 60px;
    }
    .section-tag {
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 1.8px;
      text-transform: uppercase;
      color: var(--ash-accent);
      margin-bottom: 10px;
    }
    .section-title {
      font-size: 36px;
      font-weight: 600;
      color: var(--text-main);
      margin-bottom: 14px;
    }
    .section-sub {
      font-size: 15px;
      color: var(--text-muted);
      max-width: 500px;
      margin: 0 auto;
    }

    .category-card {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 32px 24px;
      text-align: center;
      transition: all 0.3s;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .category-card:hover {
      box-shadow: 0 16px 40px rgba(43,58,82,0.12);
      transform: translateY(-6px);
      border-color: var(--ash-accent);
    }
    .category-icon {
      font-size: 48px;
      margin-bottom: 18px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .category-card h4 {
      font-size: 18px;
      font-weight: 600;
      color: var(--text-main);
      margin-bottom: 10px;
    }
    .category-card p {
      font-size: 13px;
      color: var(--text-muted);
      line-height: 1.6;
      margin: 0 0 18px 0;
    }
    .category-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: var(--ash-accent);
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: gap 0.2s, color 0.2s;
    }
    .category-link:hover { gap: 10px; color: var(--ash-dark); }

    /* ── About Section ── */
    .about-section {
      padding: 80px 0;
      background: var(--ash-bg);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
    }
    .about-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
    }
    .about-text h3 {
      font-size: 28px;
      font-weight: 600;
      color: var(--text-main);
      margin-bottom: 20px;
    }
    .about-text p {
      font-size: 15px;
      color: var(--text-muted);
      line-height: 1.8;
      margin-bottom: 16px;
    }
    .about-highlights {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-top: 28px;
    }
    .highlight-item {
      background: var(--white);
      padding: 18px;
      border-radius: var(--radius-md);
      border-left: 4px solid var(--ash-accent);
    }
    .highlight-item strong {
      display: block;
      font-size: 14px;
      color: var(--ash-dark);
      margin-bottom: 4px;
    }
    .highlight-item span {
      font-size: 12px;
      color: var(--text-muted);
    }

    /* ── Contact Section ── */
    .contact-section {
      padding: 80px 0;
      background: var(--white);
    }
    .contact-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 32px;
      margin-top: 40px;
    }
    .contact-card {
      background: var(--ash-bg);
      padding: 32px 28px;
      border-radius: var(--radius-lg);
      border: 1px solid var(--border);
      text-align: center;
    }
    .contact-card i {
      font-size: 32px;
      color: var(--ash-accent);
      margin-bottom: 16px;
    }
    .contact-card h5 {
      font-size: 16px;
      font-weight: 600;
      color: var(--text-main);
      margin-bottom: 12px;
    }
    .contact-card p {
      font-size: 13px;
      color: var(--text-muted);
      line-height: 1.6;
      margin: 0;
    }
    .contact-card a {
      color: var(--ash-accent);
      text-decoration: none;
      font-weight: 500;
    }
    .contact-card a:hover { text-decoration: underline; }

    /* ── Responsive ── */
    @media (max-width: 768px) {
      .hero-section h1 { font-size: 32px; }
      .hero-section p { font-size: 15px; }
      .btn-hero-primary, .btn-hero-outline { padding: 10px 20px; font-size: 13px; margin-bottom: 8px; }
      
      .category-card { padding: 24px 16px; }
      
      .about-content { grid-template-columns: 1fr; gap: 40px; }
      .about-highlights { grid-template-columns: 1fr; }
      
      .contact-grid { grid-template-columns: 1fr; }
      
      .section-title { font-size: 28px; }
    }
  </style>
@endsection

@section('content')

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="hero-badge">
      <i class="fas fa-check-circle"></i> Precision Manufacturing Excellence
    </div>
    <h1>Solusi Fabrikasi & Engineering <span>Terpercaya</span></h1>
    <p>PT ATMI Solo adalah perusahaan fabrikasi terkemuka yang menyediakan solusi precision parts, machinery, dan sheet metal fabrication berkualitas tinggi untuk industri modern.</p>
    <div class="hero-buttons">
      <a href="{{ route('products.categories') }}" class="btn-hero-primary">
        <i class="fas fa-box"></i> Lihat Produk
      </a>
      <a href="#kontak" class="btn-hero-outline">
        <i class="fas fa-phone"></i> Hubungi Kami
      </a>
    </div>
  </div>
</section>

<!-- Product Categories Section -->
<section class="categories-section">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">KAPASITAS PRODUKSI</div>
      <h2 class="section-title">Kategori Produk Kami</h2>
      <p class="section-sub">Kami menyediakan berbagai solusi fabrikasi untuk memenuhi kebutuhan industri Anda</p>
    </div>
    
    <div class="row">
      <div class="col-md-4 col-sm-6 mb-4">
        <div class="category-card">
          <div>
            <div class="category-icon">🏭</div>
            <h4>Machine Development</h4>
            <p>Single Purpose Machine, Product by Order, dan solusi khusus sesuai kebutuhan industri Anda</p>
          </div>
          <a href="{{ route('products.categories') }}" class="category-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-4 col-sm-6 mb-4">
        <div class="category-card">
          <div>
            <div class="category-icon">🪑</div>
            <h4>Office Furniture</h4>
            <p>Table, Chair, Cabinet, Mobile File, dan Cupboard berkualitas untuk ruang kerja modern</p>
          </div>
          <a href="{{ route('products.categories') }}" class="category-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-4 col-sm-6 mb-4">
        <div class="category-card">
          <div>
            <div class="category-icon">🔐</div>
            <h4>Wardrobe - Locker</h4>
            <p>Locker Variant dan sistem penyimpanan aman dengan berbagai pilihan design</p>
          </div>
          <a href="{{ route('products.categories') }}" class="category-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-4 col-sm-6 mb-4">
        <div class="category-card">
          <div>
            <div class="category-icon">🔧</div>
            <h4>Workshop Equipment</h4>
            <p>Workbench, Tool Cabinet, Vise, Mobile Drawer untuk efisiensi workshop Anda</p>
          </div>
          <a href="{{ route('products.categories') }}" class="category-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-4 col-sm-6 mb-4">
        <div class="category-card">
          <div>
            <div class="category-icon">🏠</div>
            <h4>Houseware Equipment</h4>
            <p>Cloth Cupboard, Hanging Cabinet, Sliding Rack, Table untuk rumah modern</p>
          </div>
          <a href="{{ route('products.categories') }}" class="category-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <div class="col-md-4 col-sm-6 mb-4">
        <div class="category-card">
          <div>
            <div class="category-icon">📦</div>
            <h4>Rack - Warehouse</h4>
            <p>Rack Compartment, Rack Pallet, Mobile Rack untuk solusi warehouse optimal</p>
          </div>
          <a href="{{ route('products.categories') }}" class="category-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About Section -->
<section class="about-section">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">TENTANG KAMI</div>
      <h2 class="section-title">PT ATMI Solo</h2>
    </div>

    <div class="about-content">
      <div class="about-text">
        <h3>Fabrikasi Presisi untuk Industri Modern</h3>
        <p>PT ATMI Solo adalah perusahaan fabrikasi dalam satu naungan ATMI Group, bergerak dalam bidang precision parts, machinery, dan sheet metal fabrication.</p>
        <p>Kami berdiri sebagai support pendidikan yang ada di Politeknik ATMI sekaligus sebagai tempat berlatih bagi mahasiswa Politeknik ATMI Surakarta, yang menjamin bahwa lulusan Politeknik ATMI benar-benar siap bekerja di industri.</p>
        
        <div class="about-highlights">
          <div class="highlight-item">
            <strong>🎓 Edukasi & Pelatihan</strong>
            <span>Support institusi pendidikan Politeknik ATMI</span>
          </div>
          <div class="highlight-item">
            <strong>⚙️ Presisi Engineering</strong>
            <span>Teknologi dan expertise tingkat industri</span>
          </div>
          <div class="highlight-item">
            <strong>🏭 Multi-Kapabilitas</strong>
            <span>Precision parts, machinery, sheet metal</span>
          </div>
          <div class="highlight-item">
            <strong>✅ Standar Kualitas</strong>
            <span>Komitmen pada excellence dan inovasi</span>
          </div>
        </div>
      </div>

      <div>
        <img src="{{ asset('adminlte/img/logo1.png') }}" alt="ATMI Logo" style="width: 100%; max-width: 300px; margin: 0 auto; display: block; opacity: 0.9;">
        <div style="background: var(--ash-bg); padding: 24px; border-radius: 10px; margin-top: 24px; text-align: center;">
          <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
            <strong style="color: var(--ash-dark);">Bermitra dengan:</strong><br>
            Politeknik ATMI Surakarta<br>
            ATMI Group - Precision Manufacturing
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section class="contact-section" id="kontak">
  <div class="container">
    <div class="section-header">
      <div class="section-tag">HUBUNGI KAMI</div>
      <h2 class="section-title">Informasi Kontak</h2>
      <p class="section-sub">Tim kami siap membantu Anda dengan kebutuhan fabrikasi dan manufacturing</p>
    </div>

    <div class="contact-grid">
      <div class="contact-card">
        <i class="fas fa-phone"></i>
        <h5>Telepon</h5>
        <p>
          <a href="tel:+62271714466">(62-271) 714466</a><br>
          <span>ext. 209/245</span>
        </p>
      </div>

      <div class="contact-card">
        <i class="fas fa-envelope"></i>
        <h5>Email</h5>
        <p>
          <a href="mailto:marketing@atmi.co.id">marketing@atmi.co.id</a><br>
          <a href="mailto:marketing@atmisolo.co.id">marketing@atmisolo.co.id</a>
        </p>
      </div>

      <div class="contact-card">
        <i class="fas fa-map-marker-alt"></i>
        <h5>Alamat</h5>
        <p>
          Jl. Adisucipto/Jl. Mojo No. 1<br>
          Karangasem, Laweyan<br>
          Surakarta 57145, Jawa Tengah
        </p>
      </div>
    </div>

    <div style="background: var(--white); border: 1px solid var(--border); border-radius: 14px; padding: 32px; margin-top: 40px; text-align: center;">
      <h4 style="font-size: 18px; font-weight: 600; color: var(--text-main); margin-bottom: 16px;">Tim Penjualan Kami</h4>
      <div class="row">
        <div class="col-md-6">
          <p style="font-size: 13px; color: var(--text-muted);"><strong>Sheet Metal Product:</strong></p>
          <p style="font-size: 13px; margin: 8px 0;">
            <a href="https://wa.me/+62822284444401" target="_blank" style="color: var(--ash-accent); text-decoration: none;">Greg: +62 822 2844 4401</a><br>
            <a href="https://wa.me/+6281329316240" target="_blank" style="color: var(--ash-accent); text-decoration: none;">Patrick: +62 813 2931 6240</a><br>
            <a href="https://wa.me/+628122790258" target="_blank" style="color: var(--ash-accent); text-decoration: none;">Albert: +62 812 2790 258</a>
          </p>
        </div>
        <div class="col-md-6">
          <p style="font-size: 13px; color: var(--text-muted);"><strong>Machine Mechanical Product:</strong></p>
          <p style="font-size: 13px; margin: 8px 0;">
            <a href="https://wa.me/+6285647058385" target="_blank" style="color: var(--ash-accent); text-decoration: none;">Dany: +62 856 4705 8385</a><br>
            <a href="https://wa.me/+6281329928700" target="_blank" style="color: var(--ash-accent); text-decoration: none;">Rubyanto: +62 813 2992 8700</a><br>
            <a href="https://wa.me/+6281393440750" target="_blank" style="color: var(--ash-accent); text-decoration: none;">Aji: +62 813 9344 0750</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection