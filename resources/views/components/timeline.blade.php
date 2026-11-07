@props(['status'])

@php
  // Flow 3 tahap di timeline (SEDANG_DIVERIFIKASI & PENOMORAN disembunyikan dari tampilan)
  $flow = ['DIAJUKAN', 'DISETUJUI', 'SELESAI'];

  // Pemetaan status internal ke tahap timeline yang terdekat/sesuai
  $statusMap = [
      'DIAJUKAN'            => 'DIAJUKAN',
      'SEDANG_DIVERIFIKASI' => 'DIAJUKAN',   // masih di tahap 1
      'PERLU_REVISI'        => 'DIAJUKAN',   // masih di tahap 1
      'DISETUJUI'           => 'DISETUJUI',
      'PENOMORAN'           => 'DISETUJUI',  // sudah disetujui, sedang penomoran
      'SELESAI'             => 'SELESAI',
  ];

  $effectiveStatus = $statusMap[$status] ?? $status;
  $currentIndex = array_search($effectiveStatus, $flow);
  if ($currentIndex === false) {
      $currentIndex = 0;
  }
@endphp

<style>
  /* ── Timeline Wrapper ── */
  .tl-wrapper {
    display: flex;
    flex-direction: column;
    width: 100%;
    padding: 8px 0;
  }

  @media (min-width: 640px) {
    .tl-wrapper {
      flex-direction: row;
      align-items: flex-start;
    }
  }

  /* ── Each step block ── */
  .tl-step {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    flex: 1;
  }

  @media (min-width: 640px) {
    .tl-step {
      flex-direction: column;
      align-items: center;
    }
  }

  /* ── Dot + connector wrapper ── */
  .tl-dot-row {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
    margin-right: 14px;
  }

  @media (min-width: 640px) {
    .tl-dot-row {
      flex-direction: row;
      align-items: center;
      width: 100%;
      margin-right: 0;
      margin-bottom: 10px;
    }
  }

  /* ── Circle dot ── */
  .tl-dot {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 700;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
    transition: all 0.3s ease;
  }

  /* Pending */
  .tl-dot.pending {
    background: #f1f5f9;
    color: #94a3b8;
    border: 2px solid #cbd5e1;
  }
  .dark .tl-dot.pending {
    background: #1e293b;
    color: #64748b;
    border-color: #334155;
  }

  /* Done (completed) */
  .tl-dot.done {
    background: #059669;
    color: #ffffff;
    border: 2px solid #047857;
    box-shadow: 0 2px 8px rgba(5, 150, 105, 0.35);
  }
  .dark .tl-dot.done {
    background: #059669;
    border-color: #10b981;
    box-shadow: 0 0 12px rgba(16, 185, 129, 0.4);
  }

  /* Active (current step) */
  .tl-dot.active {
    background: #10b981;
    color: #ffffff;
    border: 2px solid #059669;
    animation: timeline-pulse 2s infinite;
  }
  .dark .tl-dot.active {
    background: #10b981;
    border-color: #34d399;
  }

  @keyframes timeline-pulse {
    0%   { box-shadow: 0 0 0 0   rgba(16, 185, 129, 0.70); }
    50%  { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0.00); }
    100% { box-shadow: 0 0 0 0   rgba(16, 185, 129, 0.00); }
  }

  /* ── Connector lines ── */
  .tl-line {
    background: #cbd5e1;
    transition: background 0.3s ease;
    flex-shrink: 0;
  }
  .dark .tl-line {
    background: #334155;
  }

  .tl-line.done {
    background: #059669;
  }
  .dark .tl-line.done {
    background: #10b981;
  }

  /* Vertical (mobile) */
  .tl-line-v {
    width: 2px;
    height: 36px;
    margin: 4px 0;
  }

  /* Horizontal (desktop) */
  .tl-line-h {
    display: none;
    height: 2px;
    flex: 1;
    min-width: 16px;
  }

  @media (min-width: 640px) {
    .tl-line-v { display: none; }
    .tl-line-h { display: block; }
  }

  /* ── Label section ── */
  .tl-label-wrap {
    padding-bottom: 20px;
    padding-top: 2px;
  }

  @media (min-width: 640px) {
    .tl-label-wrap {
      text-align: center;
      padding-bottom: 0;
      padding-top: 0;
      padding-left: 4px;
      padding-right: 4px;
    }
  }

  .tl-label {
    font-size: 13px;
    font-weight: 600;
    color: #94a3b8;
    line-height: 1.3;
  }
  .dark .tl-label {
    color: #64748b;
  }

  .tl-label.active-label {
    color: #065f46;
    font-weight: 700;
  }
  .dark .tl-label.active-label {
    color: #34d399;
  }

  .tl-sublabel {
    font-size: 11px;
    font-weight: 600;
    margin-top: 3px;
    line-height: 1.4;
  }
</style>

<div class="tl-wrapper">
  @foreach ($flow as $i => $step)
    @php
      $done = $i < $currentIndex || $status === 'SELESAI';
      $active = $i === $currentIndex && $status !== 'SELESAI';
      $isLast = $i === count($flow) - 1;

      $dotClass = $done ? 'done' : ($active ? 'active' : 'pending');
      $labelClass = ($done || $active) ? 'active-label' : '';
      $inner = $done ? '&#10003;' : ($i + 1);
      $label = config('surat.status_label')[$step] ?? $step;
    @endphp

    <div class="tl-step">
      {{-- Dot + connector column --}}
      <div class="tl-dot-row">
        <div class="tl-dot {{ $dotClass }}">{!! $inner !!}</div>

        {{-- Vertical line below dot (mobile only) --}}
        @if (!$isLast)
          <div class="tl-line tl-line-v {{ $done ? 'done' : '' }}"></div>
        @endif

        {{-- Horizontal line to right (desktop only) --}}
        @if (!$isLast)
          <div class="tl-line tl-line-h {{ $done ? 'done' : '' }}"></div>
        @endif
      </div>

      {{-- Step label --}}
      <div class="tl-label-wrap">
        <div class="tl-label {{ $labelClass }}">{{ $label }}</div>

        @if ($step === 'DIAJUKAN' && $status === 'SEDANG_DIVERIFIKASI')
          <div class="tl-sublabel text-blue-600 dark:text-blue-400">
            Sedang diverifikasi admin
          </div>
        @endif

        @if ($step === 'DIAJUKAN' && $status === 'PERLU_REVISI')
          <div class="tl-sublabel text-amber-600 dark:text-amber-400">
            Perlu revisi dari mahasiswa
          </div>
        @endif

        @if ($step === 'DISETUJUI' && $status === 'PENOMORAN')
          <div class="tl-sublabel text-emerald-600 dark:text-emerald-400">
            Sedang penomoran surat
          </div>
        @endif
      </div>
    </div>
  @endforeach
</div>
