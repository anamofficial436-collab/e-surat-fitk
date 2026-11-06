@extends('layouts.guest', ['pageTitle' => 'Masuk — E-Surat FITK'])

@section('content')
<div class="login-wrap">
  <div class="login-card">
    {{-- Logo & Judul --}}
    <div style="text-align:center;margin-bottom:28px;">
      <div class="login-logo">
        <img src="{{ asset('img/logo-default.png') }}" alt="Logo FITK" onerror="this.style.display='none'">
      </div>
      <h1 style="font-size:26px;font-weight:700;color:#0F172A;margin:0;font-family:'Lora',Georgia,serif;letter-spacing:-0.02em;">
        E-Surat FITK
      </h1>
      <p class="text-muted" style="margin-top:6px;font-size:13.5px;">
        Layanan Pengajuan Surat Rekomendasi &amp; Akademik
      </p>
    </div>

    {{-- Kartu Form --}}
    <div class="card" style="background:#fff;border:1px solid #E2E8F0;border-radius:16px;padding:28px;box-shadow:0 4px 20px -2px rgba(15,23,42,0.06),0 2px 6px -1px rgba(15,23,42,0.04);">
      @if (session('error'))
        <div class="banner banner-error" style="border-radius:8px;margin-bottom:18px;">
          <x-icon name="x-circle" :size="16" /> <span>{{ session('error') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="banner banner-error" style="border-radius:8px;margin-bottom:18px;">
          <x-icon name="x-circle" :size="16" /> <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Identifier --}}
        <div class="field" style="margin-bottom:18px;">
          <label for="login" style="font-size:13px;font-weight:600;color:#1E293B;margin-bottom:6px;display:block;">
            NIM / Username
          </label>
          <input type="text" id="login" name="login"
                 value="{{ old('login', old('email')) }}"
                 placeholder="Masukkan NIM atau Username"
                 required autofocus
                 style="height:44px;border-radius:10px;font-size:13.5px;">
          <span class="hint" style="font-size:11.5px;color:#94A3B8;margin-top:4px;">
            Mahasiswa masukkan NIM (contoh: 2388010001) — gunakan password portal akademik Anda.
          </span>
        </div>

        {{-- Password --}}
        <div class="field" style="margin-bottom:22px;">
          <label for="password" style="font-size:13px;font-weight:600;color:#1E293B;margin-bottom:6px;display:block;">
            Password Portal
          </label>
          <div style="position:relative;display:flex;align-items:center;width:100%;">
            <input type="password" id="password" name="password"
                   placeholder="Masukkan kata sandi Anda"
                   required
                   style="height:44px;border-radius:10px;font-size:13.5px;width:100%;padding-right:44px;box-sizing:border-box;">
            <button type="button" id="togglePasswordBtn"
                    aria-label="Tampilkan kata sandi"
                    style="position:absolute;right:2px;top:50%;transform:translateY(-50%);width:40px;height:40px;border:none;background:transparent;color:#64748B;cursor:pointer;display:flex;align-items:center;justify-content:center;border-radius:8px;padding:0;outline:none;transition:color .15s,background-color .15s;">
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
        <button type="submit" class="btn btn-primary btn-block"
                style="height:44px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;">
          <x-icon name="arrow-right" :size="16" /> Masuk ke Sistem
        </button>
      </form>
    </div>

    <p style="text-align:center;font-size:12px;color:#94A3B8;margin-top:24px;line-height:1.5;">
      Fakultas Ilmu Tarbiyah dan Keguruan<br>
      Sistem Informasi Layanan Akademik
    </p>
  </div>
</div>

<style>
  #password::-ms-reveal, #password::-ms-clear { display: none; }
  #togglePasswordBtn:hover { color: #1E293B; background-color: #F1F5F9; }
  #togglePasswordBtn:active { background-color: #E2E8F0; }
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
