@props([
    'id' => 'username',
    'name' => 'username',
    'label' => 'Username Staf',
    'value' => '',
    'placeholder' => 'Masukkan nama huruf saja',
    'peringatanId' => 'peringatan-angka-username',
    'autofocus' => false,
])

<div class="mb-2">
    <div class="form-label-atelier">
        <span>{{ $label }}</span>
        <span class="badge bg-light text-muted border border-soft" style="font-size: 0.58rem; letter-spacing: 0.05em;">HANYA HURUF</span>
    </div>
    <input type="text"
           name="{{ $name }}"
           id="{{ $id }}"
           class="form-control-atelier w-100 @error($name) is-invalid @enderror"
           value="{{ old($name, $value) }}"
           placeholder="{{ $placeholder }}"
           pattern="[a-zA-Z\s]+"
           title="Username hanya boleh berupa huruf, tanpa angka atau simbol."
           autocomplete="off"
           oninput="batasiHanyaHuruf(this, '{{ $peringatanId }}')"
           required
           @if($autofocus) autofocus @endif>

    <div id="{{ $peringatanId }}" class="text-danger mt-1 d-none" style="font-size: 0.68rem;">
        <i class="bi bi-exclamation-circle me-1"></i>Username hanya boleh berupa huruf (tanpa angka atau simbol).
    </div>

    @error($name)
        <div class="text-danger mt-1" style="font-size: 0.68rem;">
            <i class="bi bi-x-circle me-1"></i>{{ $message }}
        </div>
    @enderror
</div>
