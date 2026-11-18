@extends('layouts.guest', ['pageTitle' => 'Masuk — E-Surat FITK'])

@section('content')
<div class="login-outer">

  {{-- Main Card --}}
  <div class="login-card-new">

    {{-- Emerald accent top strip --}}
    <div class="login-accent-strip"></div>

    <div class="login-card-body">

      {{-- Logo & Header --}}
      <div class="login-header">
        <div class="login-logo-wrap">
          <div class="login-logo-circle">
            <img src="{{ asset('img/logo-default.png') }}" alt="Logo FITK"
                 onerror="this.style.display='none'">
          </div>
        </div>
        <h1 class="login-title">E-Surat FITK</h1>
        <p class="login-subtitle">
          Layanan Pengajuan Surat Rekomendasi &amp; Akademik
        </p>
      </div>

      {{-- Error Banners --}}
      @if (session('error'))
        <div class="banner banner-error login-banner">
          <x-icon name="x-circle" :size="16" /> <span>{{ session('error') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="banner banner-error login-banner">
          <x-icon name="x-circle" :size="16" /> <span>{{ $errors->first() }}</span>
        </div>
      @endif

      {{-- Form --}}
      <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Identifier --}}
        <div class="field login-field">
          <label for="login" class="login-label">NIM / Username</label>
          <input type="text" id="login" name="login"
                 value="{{ old('login', old('email')) }}"
                 placeholder="Masukkan NIM atau Username"
                 required autofocus
                 class="login-input">
          <span class="hint login-hint">
            Mahasiswa masukkan NIM (contoh: 2388010001) — gunakan password portal akademik Anda.
          </span>
        </div>

        {{-- Password --}}
        <div class="field login-field" style="margin-bottom:24px;">
          <label for="password" class="login-label">Password Portal</label>
          <div style="position:relative;display:flex;align-items:center;width:100%;">
            <input type="password" id="password" name="password"
                   placeholder="Masukkan kata sandi Anda"
                   required
                   class="login-input"
                   style="padding-right:48px;">
            <button type="button" id="togglePasswordBtn"
                    aria-label="Tampilkan kata sandi"
                    class="pwd-toggle-btn">
              <span id="iconEye" style="display:flex;align-items:center;">
                <x-icon name="eye" :size="18" />
              </span>
              <span id="iconEyeOff" style="display:none;align-items:center;">
                <x-icon name="eye-off" :size="18" />
              </span>
            </button>
          </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary btn-block login-submit-btn">
          <x-icon name="arrow-right" :size="16" /> Masuk ke Sistem
        </button>
      </form>

      {{-- Footer note --}}
      <p class="login-footer-note">
        Fakultas Ilmu Tarbiyah dan Keguruan<br>
        Sistem Informasi Layanan Akademik
      </p>
    </div>
  </div>

</div>

<style>
  /* ── Layout ── */
  .login-outer {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
  }

  /* ── Card ── */
  .login-card-new {
    background: #ffffff;
    border-radius: 20px;
    box-shadow:
      0 0 0 1px rgba(16,185,129,0.10),
      0 8px 32px -4px rgba(15,23,42,0.10),
      0 2px 8px -2px rgba(15,23,42,0.06);
    width: 100%;
    max-width: 420px;
    overflow: hidden;
    position: relative;
    transition: box-shadow 0.2s ease;
  }

  .login-card-new:hover {
    box-shadow:
      0 0 0 1px rgba(16,185,129,0.18),
      0 12px 40px -6px rgba(15,23,42,0.13),
      0 4px 12px -2px rgba(15,23,42,0.07);
  }

  /* ── Emerald accent strip ── */
  .login-accent-strip {
    height: 5px;
    background: linear-gradient(90deg, #059669 0%, #10b981 50%, #34d399 100%);
    width: 100%;
  }

  /* ── Card body padding ── */
  .login-card-body {
    padding: 32px 32px 28px;
  }

  /* ── Logo & Header ── */
  .login-header {
    text-align: center;
    margin-bottom: 28px;
  }

  .login-logo-wrap {
    display: flex;
    justify-content: center;
    margin-bottom: 14px;
  }

  .login-logo-circle {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 40%, #6ee7b7 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow:
      0 0 0 4px rgba(16,185,129,0.12),
      0 4px 14px -2px rgba(16,185,129,0.25);
    overflow: hidden;
    padding: 10px;
  }

  .login-logo-circle img {
    width: 100%;
    height: 100%;
    object-fit: contain;
  }

  .login-title {
    font-size: 24px;
    font-weight: 700;
    color: #0F172A;
    font-family: 'Lora', Georgia, serif;
    letter-spacing: -0.02em;
    line-height: 1.2;
    margin-bottom: 6px;
  }

  .login-subtitle {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
  }

  /* ── Error banners ── */
  .login-banner {
    border-radius: 10px;
    margin-bottom: 18px;
  }

  /* ── Form fields ── */
  .login-field {
    margin-bottom: 18px;
  }

  .login-label {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
    margin-bottom: 7px;
    display: block;
    letter-spacing: 0.01em;
  }

  .login-input {
    display: block;
    width: 100%;
    height: 44px;
    border-radius: 10px;
    font-size: 13.5px;
    font-family: inherit;
    color: #0F172A;
    background: #F8FAFC;
    border: 1.5px solid #E2E8F0;
    padding: 0 14px;
    outline: none;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    box-sizing: border-box;
  }

  .login-input::placeholder {
    color: #94A3B8;
  }

  .login-input:hover {
    border-color: #CBD5E1;
    background: #fff;
  }

  .login-input:focus {
    border-color: #10b981;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
  }

  .login-hint {
    font-size: 11.5px;
    color: #94A3B8;
    margin-top: 5px;
    display: block;
    line-height: 1.5;
  }

  /* ── Password toggle ── */
  #password::-ms-reveal,
  #password::-ms-clear { display: none; }

  .pwd-toggle-btn {
    position: absolute;
    right: 2px;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border: none;
    background: transparent;
    color: #64748B;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    padding: 0;
    outline: none;
    transition: color 0.15s, background-color 0.15s;
  }

  .pwd-toggle-btn:hover {
    color: #10b981;
    background-color: #F0FDF4;
  }

  .pwd-toggle-btn:active {
    background-color: #D1FAE5;
  }

  /* ── Submit button ── */
  .login-submit-btn {
    height: 46px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    border: none;
    color: #fff;
    letter-spacing: 0.01em;
    box-shadow: 0 4px 14px -2px rgba(16,185,129,0.4);
    transition:
      transform 0.12s ease,
      box-shadow 0.15s ease,
      filter 0.15s ease;
  }

  .login-submit-btn:hover {
    filter: brightness(1.06);
    box-shadow: 0 6px 18px -2px rgba(16,185,129,0.5);
  }

  .login-submit-btn:active {
    transform: scale(0.97);
    box-shadow: 0 2px 8px -2px rgba(16,185,129,0.35);
  }

  /* ── Footer note ── */
  .login-footer-note {
    text-align: center;
    font-size: 11.5px;
    color: #94A3B8;
    margin-top: 24px;
    line-height: 1.6;
  }

  /* ── Responsive Mobile Optimizations ── */
  @media (max-width: 480px) {
    .login-card-new {
      border-radius: 18px;
      box-shadow: 0 4px 20px -2px rgba(15,23,42,0.08);
      max-width: 100%;
    }
    .login-card-body {
      padding: 24px 18px 20px;
    }
    .login-header {
      margin-bottom: 20px;
    }
    .login-logo-wrap {
      margin-bottom: 12px;
    }
    .login-logo-circle {
      width: 58px;
      height: 58px;
      padding: 8px;
      box-shadow: 0 0 0 3px rgba(16,185,129,0.12), 0 3px 10px -2px rgba(16,185,129,0.22);
    }
    .login-title {
      font-size: 20px;
      margin-bottom: 4px;
    }
    .login-subtitle {
      font-size: 12px;
      line-height: 1.45;
    }
    .login-field {
      margin-bottom: 15px;
    }
    .login-label {
      font-size: 12.5px;
      margin-bottom: 5px;
    }
    .login-input {
      height: 42px;
      font-size: 13px;
      padding: 0 12px;
      border-radius: 10px;
    }
    .login-hint {
      font-size: 11px;
      margin-top: 4px;
      line-height: 1.4;
    }
    .pwd-toggle-btn {
      width: 36px;
      height: 36px;
    }
    .login-submit-btn {
      height: 44px;
      font-size: 13.5px;
      border-radius: 10px;
    }
    .login-footer-note {
      font-size: 11px;
      margin-top: 18px;
      line-height: 1.5;
    }
  }
</style>

<script>
  (function () {
    var passwordInput = document.getElementById('password');
    var toggleBtn     = document.getElementById('togglePasswordBtn');
    var iconEye       = document.getElementById('iconEye');
    var iconEyeOff    = document.getElementById('iconEyeOff');

    if (toggleBtn && passwordInput) {
      toggleBtn.addEventListener('click', function (e) {
        e.preventDefault();
        var isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

        if (isPassword) {
          iconEye.style.display    = 'none';
          iconEyeOff.style.display = 'flex';
          toggleBtn.setAttribute('aria-label', 'Sembunyikan kata sandi');
        } else {
          iconEye.style.display    = 'flex';
          iconEyeOff.style.display = 'none';
          toggleBtn.setAttribute('aria-label', 'Tampilkan kata sandi');
        }
        passwordInput.focus();
      });
    }
  })();
</script>
@endsection
