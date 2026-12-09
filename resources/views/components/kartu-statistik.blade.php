@props([
    'label',
    'nilai',
    'keterangan' => '',
    'ikon' => 'bi-bar-chart',
])

<div class="card-atelier p-3 h-100 bg-white">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <span class="tracking-editorial text-muted" style="font-size: 0.62rem;">{{ $label }}</span>
        <div class="p-2 rounded bg-card-alt text-dark d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
            <i class="bi {{ $ikon }} fs-6"></i>
        </div>
    </div>
    <div class="font-serif fw-bold text-dark fs-4 mb-1">{{ $nilai }}</div>
    @if($keterangan)
        <span class="text-muted" style="font-size: 0.72rem;">{{ $keterangan }}</span>
    @endif
</div>
