@php
  $currentLocale = app()->getLocale();
  $languages = [
      'id' => ['label' => 'ID', 'name' => 'Indonesia', 'flag' => '🇮🇩'],
      'en' => ['label' => 'EN', 'name' => 'English',   'flag' => '🇬🇧'],
      'ar' => ['label' => 'AR', 'name' => 'العربية',   'flag' => '🇸🇦'],
  ];
  $current = $languages[$currentLocale] ?? $languages['id'];
  $uid = 'lang_' . bin2hex(random_bytes(3));
@endphp

<div class="lang-switcher-dropdown" id="{{ $uid }}_wrap" style="position:relative; display:inline-block;">
  <button type="button"
          id="{{ $uid }}_btn"
          onclick="toggleLangMenu('{{ $uid }}')"
          class="btn-lang-toggle"
          title="{{ __('Pilih Bahasa') }}"
          style="display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border-radius:8px; border:1px solid #CBD5E1; background:#FFFFFF; font-size:12.5px; font-weight:700; color:#334155; cursor:pointer; transition:all 0.15s ease; box-shadow:0 1px 2px rgba(0,0,0,0.03);">
    <span>{{ $current['flag'] }}</span>
    <span>{{ $current['label'] }}</span>
    <svg id="{{ $uid }}_arrow" style="width:12px; height:12px; transition:transform 0.2s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="6 9 12 15 18 9"></polyline>
    </svg>
  </button>

  <div id="{{ $uid }}_menu"
       class="lang-menu"
       style="display:none; position:absolute; right:0; top:calc(100% + 6px); width:145px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:10px; box-shadow:0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); padding:4px; z-index:9999;">
    @foreach ($languages as $code => $lang)
      <a href="{{ route('lang.switch', $code) }}"
         style="display:flex; align-items:center; gap:8px; padding:8px 10px; border-radius:6px; font-size:12.5px; font-weight:{{ $currentLocale === $code ? '700' : '500' }}; color:{{ $currentLocale === $code ? '#065F46' : '#1E293B' }}; background:{{ $currentLocale === $code ? '#ECFDF5' : 'transparent' }}; text-decoration:none; transition:background 0.12s ease;"
         onmouseover="if('{{ $currentLocale }}' !== '{{ $code }}') this.style.background='#F8FAFC';"
         onmouseout="if('{{ $currentLocale }}' !== '{{ $code }}') this.style.background='transparent';">
        <span style="font-size:14px;">{{ $lang['flag'] }}</span>
        <span>{{ $lang['name'] }}</span>
        @if ($currentLocale === $code)
          <span style="margin-left:auto; width:6px; height:6px; border-radius:50%; background:#065F46;"></span>
        @endif
      </a>
    @endforeach
  </div>
</div>

<script>
if (typeof toggleLangMenu === 'undefined') {
  function toggleLangMenu(uid) {
    var menu = document.getElementById(uid + '_menu');
    var arrow = document.getElementById(uid + '_arrow');
    if (!menu) return;
    var isHidden = menu.style.display === 'none' || menu.style.display === '';
    menu.style.display = isHidden ? 'block' : 'none';
    if (arrow) arrow.style.transform = isHidden ? 'rotate(180deg)' : '';
  }

  document.addEventListener('click', function(e) {
    document.querySelectorAll('.lang-switcher-dropdown').forEach(function(wrap) {
      if (!wrap.contains(e.target)) {
        var menu = wrap.querySelector('.lang-menu');
        var arrow = wrap.querySelector('svg');
        if (menu) menu.style.display = 'none';
        if (arrow) arrow.style.transform = '';
      }
    });
  });
}
</script>
