{{-- ── Navbar ── --}}
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/">
      <img src="{{ asset('adminlte/img/logo2.png') }}" alt="ATMI" class="navbar-logo">
     
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li class="nav-item">
          <a class="nav-link active" href="/">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('home') }}#about">Tentang Kami</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="capacityDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Kapasitas</a>
          <ul class="dropdown-menu" aria-labelledby="capacityDropdown">
            <li><a class="dropdown-item" href="#">Precision Parts</a></li>
            <li><a class="dropdown-item" href="#">Machinery Manufacturing</a></li>
            <li><a class="dropdown-item" href="#">Sheet Metal Fabrication</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Spesifikasi Teknis</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('products.categories') }}">Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/#kontak">Hubungi Kami</a>
        </li>

        @auth
          @if (auth()->user()->role === 'admin')
            <li class="nav-item ms-2">
              <a class="btn-nav" href="{{ route('dashboard') }}">
                <i class="fas fa-th-large" style="margin-right:5px; font-size:12px;"></i> Dashboard
              </a>
            </li>
            <li class="nav-item ms-2">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
              @csrf
              <button type="submit" class="btn-nav" style="border: none; background: none; cursor: pointer; padding: 6px 18px;">
                <i class="fas fa-sign-out-alt" style="margin-right:5px; font-size:12px;"></i> Keluar
              </button>
            </form>
          </li>
          @endif
        @endauth

      
      </ul>
    </div>
  </div>
</nav>
