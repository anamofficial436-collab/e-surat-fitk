@php
  $currentLocale = app()->getLocale();
  $languages = [
      'id' => [
          'label' => 'ID', 
          'name' => 'Indonesia (ID)', 
          'flagUrl' => 'https://flagcdn.com/w40/id.png'
      ],
      'en' => [
          'label' => 'EN', 
          'name' => 'English (EN)', 
          'flagUrl' => 'https://flagcdn.com/w40/gb.png'
      ],
      'ar' => [
          'label' => 'AR', 
          'name' => 'العربية (SA)', 
          'flagUrl' => 'https://flagcdn.com/w40/sa.png'
      ],
  ];
  $current = $languages[$currentLocale] ?? $languages['id'];
@endphp

<div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block text-left">
  {{-- Trigger Button --}}
  <button type="button"
          @click="open = !open"
          :aria-expanded="open"
          title="{{ __('Pilih Bahasa') }}"
          class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 shadow-xs hover:border-emerald-300 dark:hover:border-emerald-600 transition-all duration-150 active:scale-[0.97]">
    <img src="{{ $current['flagUrl'] }}" alt="{{ $current['label'] }}" class="w-5 h-3.5 object-cover rounded-xs shadow-xs">
    <span class="font-semibold">{{ $current['label'] }}</span>
    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="6 9 12 15 18 9"></polyline>
    </svg>
  </button>

  {{-- Glassmorphism Dropdown Menu --}}
  <div x-show="open"
       x-cloak
       x-transition:enter="transition ease-out duration-150"
       x-transition:enter-start="opacity-0 scale-95 translate-y-1"
       x-transition:enter-end="opacity-100 scale-100 translate-y-0"
       x-transition:leave="transition ease-in duration-100"
       x-transition:leave-start="opacity-100 scale-100 translate-y-0"
       x-transition:leave-end="opacity-0 scale-95 translate-y-1"
       class="absolute right-0 mt-2 w-48 rounded-2xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl border border-slate-200/90 dark:border-slate-800 shadow-2xl p-1.5 z-50 divide-y divide-slate-100 dark:divide-slate-800">
    <div class="py-1">
      @foreach ($languages as $code => $lang)
        <a href="{{ route('lang.switch', $code) }}"
           class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-colors duration-150 {{ $currentLocale === $code ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 font-bold' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-800' }}">
          <div class="flex items-center gap-2.5">
            <img src="{{ $lang['flagUrl'] }}" alt="{{ $lang['label'] }}" class="w-5 h-3.5 object-cover rounded-xs shadow-xs">
            <span>{{ $lang['name'] }}</span>
          </div>
          @if ($currentLocale === $code)
            <span class="w-2 h-2 rounded-full bg-emerald-600 dark:bg-emerald-400 shadow-xs"></span>
          @endif
        </a>
      @endforeach
    </div>
  </div>
</div>