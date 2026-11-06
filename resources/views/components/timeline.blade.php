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

<div class="timeline">
  @foreach ($flow as $i => $step)
    @php
      $done = $i < $currentIndex || $status === 'SELESAI';
      $active = $i === $currentIndex && $status !== 'SELESAI';
      $isLast = $i === count($flow) - 1;

      $dotClass = $done ? 'done' : ($active ? 'active' : '');
      $labelClass = ($done || $active) ? 'active-label' : '';
      $inner = $done ? '&#10003;' : ($i + 1);
      $label = config('surat.status_label')[$step] ?? $step;
    @endphp

    <div class="timeline-step">
      <div class="timeline-dot-col">
        <div class="timeline-dot {{ $dotClass }}">{!! $inner !!}</div>
        @if (!$isLast)
          <div class="timeline-line {{ $done ? 'done' : '' }}"></div>
        @endif
      </div>
      <div class="timeline-label {{ $labelClass }}">
        {{ $label }}
        @if ($step === 'DIAJUKAN' && $status === 'SEDANG_DIVERIFIKASI')
          <div style="font-size:11px; color:#2563eb; font-weight:500; margin-top:2px;">
            Sedang diverifikasi admin
          </div>
        @endif
        @if ($step === 'DIAJUKAN' && $status === 'PERLU_REVISI')
          <div style="font-size:11px; color:#c2410c; font-weight:500; margin-top:2px;">
            Perlu revisi dari mahasiswa
          </div>
        @endif
        @if ($step === 'DISETUJUI' && $status === 'PENOMORAN')
          <div style="font-size:11px; color:#059669; font-weight:500; margin-top:2px;">
            Sedang penomoran surat
          </div>
        @endif
      </div>
    </div>
  @endforeach
</div>
