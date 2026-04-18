<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'ATMI') - Sistem Manajemen Admin</title>
  <link rel="icon" href="{{ asset('adminlte/img/logo1.png') }}" type="image/x-icon">

  <!-- Google Font: DM Sans -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap">
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --ash-dark:   #2B3A52;
      --ash-mid:    #3D5270;
      --ash-accent: #4F6B8F;
      --ash-light:  #7A9BBF;
      --ash-pale:   #C8D8EC;
      --ash-bg:     #EEF3F9;
      --white:      #FFFFFF;
      --text-main:  #1C2B3A;
      --text-muted: #5A7490;
      --text-hint:  #9AAFBF;
      --border:     rgba(79, 107, 143, 0.18);
      --radius-sm:  6px;
      --radius-md:  10px;
      --radius-lg:  14px;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      color: var(--text-main);
      background: var(--white);
    }

    /* ── Navbar ── */
    .navbar {
      background: var(--white);
      border-bottom: 1px solid var(--border);
      padding: 0.85rem 0;
    }
    .navbar-brand {
      font-size: 20px;
      font-weight: 600;
      color: var(--ash-dark) !important;
      letter-spacing: 1.5px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .brand-icon-sm {
      width: 28px;
      height: 28px;
      border-radius: 6px;
      background: var(--ash-dark);
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .brand-icon-sm svg { display: block; }
    
    .navbar-logo {
      width: 80px;
      height: 50px;
      border-radius: 6px;
      object-fit: fit;
      margin-right: 6px;
    }

    .nav-link {
      font-size: 14px;
      font-weight: 500;
      color: var(--text-muted) !important;
      padding: 0.4rem 0.85rem !important;
      border-radius: var(--radius-sm);
      transition: color 0.15s, background 0.15s;
    }
    .nav-link:hover, .nav-link.active {
      color: var(--ash-dark) !important;
      background: var(--ash-bg);
    }
    .btn-nav {
      font-size: 13px;
      font-weight: 500;
      padding: 6px 18px;
      border-radius: var(--radius-sm);
      background: var(--ash-dark);
      color: var(--white) !important;
      border: none;
      transition: background 0.15s;
    }
    .btn-nav:hover { background: var(--ash-mid); color: var(--white) !important; }

    /* ── Dropdown Menu ── */
    .dropdown-menu {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
      box-shadow: 0 4px 12px rgba(43, 58, 82, 0.1);
    }
    .dropdown-item {
      color: var(--text-muted);
      font-size: 14px;
      font-weight: 500;
      padding: 8px 16px;
      transition: background 0.15s, color 0.15s;
    }
    .dropdown-item:hover,
    .dropdown-item:focus {
      background: var(--ash-bg);
      color: var(--ash-dark);
    }
    .dropdown-item.active {
      background: var(--ash-accent);
      color: var(--white);
    }
    .dropdown-divider {
      border-color: var(--border);
      margin: 0.5rem 0;
    }

    /* ── Footer ── */
    footer {
      background: var(--ash-dark);
      padding: 28px 0;
      margin-top: auto;
    }
    footer p {
      font-size: 13px;
      color: rgba(200, 216, 236, 0.65);
      margin: 0;
      text-align: center;
    }
    footer .heart { color: #7A9BBF; }

    @yield('extra_css');


  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  {{-- Include Navbar --}}
  @include('layouts.navbar')

  {{-- Main Content --}}
  <main class="flex-grow-1">
    @yield('content')
  </main>

  {{-- Include Footer --}}
  @include('layouts.footer')

  {{-- Scripts --}}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
  @yield('extra_js')
</body>
</html>
