@extends('layouts.guest', ['pageTitle' => 'Daftar Akun — E-Surat FITK'])

@section('content')
<div class="login-outer w-full flex items-center justify-center p-4">
  {{-- Main Card --}}
  <div class="login-card-new w-full max-w-md bg-white/95 backdrop-blur-md rounded-2xl border border-slate-200/80 shadow-xl overflow-hidden">
    {{-- Emerald accent top strip --}}
    <div class="h-1.5 w-full bg-gradient-to-r from-emerald-600 via-teal-500 to-emerald-600"></div>

    <div class="p-6 sm:p-8 space-y-6">
      {{-- Header --}}
      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto border border-emerald-200/80 shadow-xs">
          <x-icon name="user" :size="24" />
        </div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
          Daftar Akun Baru
        </h1>
        <p class="text-xs text-slate-500 font-medium">
          Portal Persuratan Digital Mahasiswa FITK UIN Siber Cirebon
        </p>
      </div>

      <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div class="space-y-1.5">
          <label for="name" class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                 placeholder="Nama lengkap sesuai KTM"
                 class="w-full h-11 px-3.5 text-xs font-medium rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
          <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-red-600" />
        </div>

        <!-- Email Address -->
        <div class="space-y-1.5">
          <label for="email" class="block text-xs font-bold text-slate-700">Alamat Email Mahasiswa</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                 placeholder="nim@syekhnurjati.ac.id"
                 class="w-full h-11 px-3.5 text-xs font-medium rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
          <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-600" />
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
          <label for="password" class="block text-xs font-bold text-slate-700">Kata Sandi</label>
          <input id="password" type="password" name="password" required autocomplete="new-password"
                 placeholder="Minimal 8 karakter"
                 class="w-full h-11 px-3.5 text-xs font-medium rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
          <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-600" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-1.5">
          <label for="password_confirmation" class="block text-xs font-bold text-slate-700">Konfirmasi Kata Sandi</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                 placeholder="Ulangi kata sandi Anda"
                 class="w-full h-11 px-3.5 text-xs font-medium rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
          <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-red-600" />
        </div>

        <div class="pt-2">
          <button type="submit" 
                  class="w-full h-11 inline-flex items-center justify-center gap-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md hover:shadow-lg transition-all active:scale-[0.97]">
            <span>Daftar Akun</span>
            <x-icon name="arrow-right" :size="14" />
          </button>
        </div>

        <div class="text-center pt-2">
          <a class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline" href="{{ route('login') }}">
            {{ __('Sudah memiliki akun? Masuk ke sistem') }}
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
