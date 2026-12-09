@props([
    'id' => 'kata_sandi',
    'name' => 'kata_sandi',
    'label' => 'Kata Sandi',
    'placeholder' => 'Masukkan kata sandi',
    'ikonId' => 'ikon_mata',
    'catatanKanan' => null,
    'tautanKananHref' => null,
    'tautanKananTeks' => null,
    'marginBottom' => 'mb-2',
])

<div class="{{ $marginBottom }}">
    <div class="form-label-atelier">
        <span>{{ $label }}</span>
        @if($tautanKananHref && $tautanKananTeks)
            <a href="{{ $tautanKananHref }}" class="link-atelier fw-normal text-capitalize" style="font-size: 0.66rem;">
                {{ $tautanKananTeks }}
            </a>
        @elseif($catatanKanan)
            <span class="text-muted fw-normal" style="font-size: 0.62rem;">{{ $catatanKanan }}</span>
        @endif
    </div>
    <div class="input-group-atelier">
        <input type="password"
               name="{{ $name }}"
               id="{{ $id }}"
               class="form-control-atelier @error($name) is-invalid @enderror"
               placeholder="{{ $placeholder }}"
               autocomplete="new-password"
               required>
        <button type="button"
                class="btn-atelier-eye"
                onclick="toggleLihatSandi('{{ $id }}', '{{ $ikonId }}')"
                aria-label="Tampilkan atau sembunyikan kata sandi"
                title="Tampilkan / Sembunyikan Kata Sandi"
                tabindex="-1">
            <i class="bi bi-eye" id="{{ $ikonId }}"></i>
        </button>
    </div>
    @error($name)
        <div class="text-danger mt-1" style="font-size: 0.68rem;">
            <i class="bi bi-x-circle me-1"></i>{{ $message }}
        </div>
    @enderror
</div>
