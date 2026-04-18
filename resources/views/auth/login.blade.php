<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin - ATMI</title>

  <!-- Google Font: DM Sans -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --ash-dark:    #2B3A52;
      --ash-mid:     #3D5270;
      --ash-accent:  #4F6B8F;
      --ash-light:   #7A9BBF;
      --ash-pale:    #C8D8EC;
      --ash-bg:      #EEF3F9;
      --white:       #FFFFFF;
      --text-main:   #1C2B3A;
      --text-muted:  #5A7490;
      --text-hint:   #9AAFBF;
      --border:      rgba(79, 107, 143, 0.18);
      --border-focus:rgba(79, 107, 143, 0.55);
      --danger-bg:   #FEF2F2;
      --danger-bdr:  #FECACA;
      --danger-txt:  #7F1D1D;
      --radius-sm:   6px;
      --radius-md:   10px;
      --radius-lg:   14px;
    }

    html, body {
      height: 100%;
      font-family: 'DM Sans', sans-serif;
      background: var(--ash-bg);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    /* ── Outer wrapper ── */
    .login-wrapper {
      width: 100%;
      max-width: 860px;
      min-height: 520px;
      display: flex;
      border-radius: var(--radius-lg);
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(43, 58, 82, 0.18), 0 4px 16px rgba(43, 58, 82, 0.1);
    }

    /* ── Left panel ── */
    .panel-left {
      width: 300px;
      flex-shrink: 0;
      background: var(--ash-dark);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 2.5rem 2rem;
      gap: 2rem;
      position: relative;
      overflow: hidden;
    }

    /* Subtle background grid */
    .panel-left::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
      background-size: 32px 32px;
    }

    /* Decorative circle */
    .panel-left::after {
      content: '';
      position: absolute;
      bottom: -80px;
      right: -80px;
      width: 220px;
      height: 220px;
      border-radius: 50%;
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.07);
    }

    .brand-wrap {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      text-align: center;
    }

    .brand-icon {
      width: 64px;
      height: 64px;
      border-radius: var(--radius-md);
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.18);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .brand-icon svg { opacity: 0.9; }

    .brand-logo {
      width: 100%;
      height: 100%;
      object-fit: fit;
      border-radius: var(--radius-md);
    }

    .brand-name {
      font-size: 26px;
      font-weight: 600;
      color: var(--white);
      letter-spacing: 3px;
    }

    .brand-tagline {
      font-size: 11px;
      color: var(--ash-pale);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      opacity: 0.75;
    }

    /* Decorative data bars */
    .deco-bars {
      position: relative;
      z-index: 1;
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 7px;
    }

    .deco-bar {
      height: 6px;
      border-radius: 3px;
      background: rgba(255,255,255,0.1);
    }
    .deco-bar.b1 { width: 80%; background: rgba(200,216,236,0.3); }
    .deco-bar.b2 { width: 55%; background: rgba(200,216,236,0.18); }
    .deco-bar.b3 { width: 70%; background: rgba(200,216,236,0.12); }
    .deco-bar.b4 { width: 40%; background: rgba(200,216,236,0.22); }

    /* ── Right panel ── */
    .panel-right {
      flex: 1;
      background: var(--white);
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 3rem 2.5rem;
    }

    .form-heading { margin-bottom: 1.75rem; }
    .form-title {
      font-size: 22px;
      font-weight: 600;
      color: var(--text-main);
    }
    .form-subtitle {
      font-size: 13px;
      color: var(--text-muted);
      margin-top: 5px;
    }

    /* Alert */
    .alert-error {
      background: var(--danger-bg);
      border: 1px solid var(--danger-bdr);
      border-radius: var(--radius-sm);
      padding: 10px 14px;
      font-size: 13px;
      color: var(--danger-txt);
      margin-bottom: 18px;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }
    .alert-error ul { margin: 0; padding-left: 16px; }
    .alert-close {
      margin-left: auto;
      background: none;
      border: none;
      cursor: pointer;
      color: var(--danger-txt);
      font-size: 16px;
      line-height: 1;
      padding: 0;
    }

    /* Field */
    .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
    .field label { font-size: 12px; font-weight: 500; color: var(--text-muted); letter-spacing: 0.3px; }

    .input-wrap { position: relative; }
    .input-wrap input {
      width: 100%;
      height: 42px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--border);
      background: var(--ash-bg);
      color: var(--text-main);
      font-size: 14px;
      font-family: 'DM Sans', sans-serif;
      padding: 0 40px 0 14px;
      outline: none;
      transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    }
    .input-wrap input:focus {
      border-color: var(--ash-accent);
      background: var(--white);
      box-shadow: 0 0 0 3px rgba(79, 107, 143, 0.12);
    }
    .input-wrap input::placeholder { color: var(--text-hint); }
    .input-wrap input.is-invalid { border-color: #FCA5A5; background: var(--danger-bg); }
    .invalid-feedback { font-size: 12px; color: #DC2626; margin-top: 3px; display: block; }

    .input-icon {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-hint);
      font-size: 13px;
      pointer-events: none;
    }
    .input-icon.toggle-pw { pointer-events: all; cursor: pointer; }
    .input-icon.toggle-pw:hover { color: var(--ash-accent); }

    /* Options row */
    .row-opts {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .remember-label {
      display: flex;
      align-items: center;
      gap: 7px;
      font-size: 13px;
      color: var(--text-muted);
      cursor: pointer;
      user-select: none;
    }
    .remember-label input[type="checkbox"] {
      width: 15px;
      height: 15px;
      accent-color: var(--ash-accent);
      cursor: pointer;
    }

    .forgot-link {
      font-size: 13px;
      color: var(--ash-accent);
      text-decoration: none;
      background: none;
      border: none;
      cursor: pointer;
      font-family: 'DM Sans', sans-serif;
      padding: 0;
    }
    .forgot-link:hover { color: var(--ash-dark); text-decoration: underline; }

    /* Submit button */
    .btn-submit {
      width: 100%;
      height: 42px;
      background: var(--ash-dark);
      color: var(--white);
      border: none;
      border-radius: var(--radius-sm);
      font-size: 14px;
      font-weight: 500;
      font-family: 'DM Sans', sans-serif;
      cursor: pointer;
      letter-spacing: 0.3px;
      transition: background 0.15s, transform 0.1s;
    }
    .btn-submit:hover { background: var(--ash-mid); }
    .btn-submit:active { transform: scale(0.99); }

    /* Divider */
    .divider {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 18px 0 14px;
    }
    .divider-line { flex: 1; height: 1px; background: var(--border); }
    .divider-label { font-size: 11px; color: var(--text-hint); letter-spacing: 0.5px; text-transform: uppercase; }

    /* Demo card */
    .demo-card {
      background: var(--ash-bg);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      padding: 10px 14px;
    }
    .demo-card-label {
      font-size: 10px;
      font-weight: 500;
      color: var(--text-hint);
      letter-spacing: 0.8px;
      text-transform: uppercase;
      margin-bottom: 6px;
    }
    .demo-row { display: flex; gap: 8px; font-size: 12px; color: var(--text-muted); }
    .demo-key { color: var(--text-hint); min-width: 52px; }

    /* Responsive */
    @media (max-width: 640px) {
      .login-wrapper { flex-direction: column; max-width: 400px; min-height: unset; }
      .panel-left { width: 100%; min-height: 160px; padding: 1.5rem; }
      .deco-bars { display: none; }
      .panel-right { padding: 2rem 1.5rem; }
    }
  </style>
</head>
<body>

<div class="login-wrapper">

  {{-- ── Left brand panel ── --}}
  <div class="panel-left">
    <div class="brand-wrap">
      <div class="brand-icon">
        <img src="{{ asset('adminlte/img/logo1.png') }}" alt="ATMI" class="brand-logo">
      </div>
      <div class="brand-name">ATMI</div>
      <div class="brand-tagline">Admin Portal</div>
    </div>

    <div class="deco-bars">
      <div class="deco-bar b1"></div>
      <div class="deco-bar b2"></div>
      <div class="deco-bar b3"></div>
      <div class="deco-bar b4"></div>
    </div>
  </div>

  {{-- ── Right form panel ── --}}
  <div class="panel-right">

    <div class="form-heading">
      <div class="form-title">Selamat datang</div>
      <div class="form-subtitle">Masuk sebagai administrator ATMI</div>
    </div>

    {{-- Error alerts --}}
    @if ($errors->any())
      <div class="alert-error" id="alert-box">
        <i class="fas fa-exclamation-circle" style="margin-top:2px; color:#EF4444;"></i>
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button class="alert-close" onclick="document.getElementById('alert-box').remove()" aria-label="Close">&times;</button>
      </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" novalidate>
      @csrf

      {{-- Email --}}
      <div class="field">
        <label for="email">Email</label>
        <div class="input-wrap">
          <input
            type="email"
            id="email"
            name="email"
            placeholder="admin@atmi.com"
            value="{{ old('email') }}"
            class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
            required
            autofocus
          />
          <span class="input-icon"><i class="fas fa-envelope"></i></span>
        </div>
        @error('email')
          <span class="invalid-feedback">{{ $message }}</span>
        @enderror
      </div>

      {{-- Password --}}
      <div class="field">
        <label for="password">Password</label>
        <div class="input-wrap">
          <input
            type="password"
            id="password"
            name="password"
            placeholder="••••••••"
            class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
            required
          />
          <span class="input-icon toggle-pw" onclick="togglePassword()" title="Tampilkan password">
            <i class="fas fa-eye" id="pw-icon"></i>
          </span>
        </div>
        @error('password')
          <span class="invalid-feedback">{{ $message }}</span>
        @enderror
      </div>

      {{-- Remember + Forgot --}}
      <div class="row-opts">
        <label class="remember-label">
          <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
          Ingat saya
        </label>
        <a href="#" class="forgot-link">Lupa password?</a>
      </div>

      <button type="submit" class="btn-submit">
        <i class="fas fa-sign-in-alt" style="margin-right:6px;"></i> Masuk
      </button>
    </form>

    <div class="divider">
      <div class="divider-line"></div>
      <span class="divider-label">Demo</span>
      <div class="divider-line"></div>
    </div>

    <div class="demo-card">
      <div class="demo-card-label">Demo credentials</div>
      <div class="demo-row"><span class="demo-key">Email</span> admin@atmi.com</div>
      <div class="demo-row" style="margin-top:3px;"><span class="demo-key">Password</span> password123</div>
    </div>

  </div>
</div>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- AdminLTE App -->
<script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>

<script>
  function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('pw-icon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
      input.type = 'password';
      icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
  }
</script>

</body>
</html>