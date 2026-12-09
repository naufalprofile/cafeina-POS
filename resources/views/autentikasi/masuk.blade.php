@extends('layout.autentikasi')

@section('judul', 'Masuk ' . ucfirst($portal['peran']) . ' — Kafeina')
@section('lencana_portal', $portal['lencana'])
@section('keterangan_halaman', $portal['subjudul_masuk'])

@section('konten')
    <form action="{{ route($portal['rute_masuk_proses']) }}" method="POST" autocomplete="off">
        @csrf

        <x-input-username
            id="username_masuk"
            label="Username {{ ucfirst($portal['peran']) }}"
            :placeholder="$portal['placeholder_username']"
            peringatanId="peringatan-angka-masuk"
            :autofocus="true"
        />

        <x-input-sandi
            id="kata_sandi_masuk"
            name="kata_sandi"
            label="Kata Sandi"
            placeholder="Masukkan kata sandi"
            ikonId="ikon_mata_masuk"
            :tautanKananHref="route($portal['rute_lupa'])"
            tautanKananTeks="Lupa sandi?"
            marginBottom="mb-2"
        />

        <div class="mb-3 d-flex align-items-center">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="ingat_saya" id="ingat_saya" value="1" {{ old('ingat_saya') ? 'checked' : '' }} style="cursor: pointer;">
                <label class="form-check-label text-muted" for="ingat_saya" style="font-size: 0.72rem; cursor: pointer;">
                    Ingat sesi saya
                </label>
            </div>
        </div>

        <button type="submit" class="btn-atelier-submit mb-3">
            <span>MASUK {{ strtoupper($portal['peran']) }}</span>
            <i class="bi bi-arrow-right"></i>
        </button>

        <div class="text-center pt-2 border-top border-soft">
            <span class="text-muted" style="font-size: 0.74rem;">Belum memiliki akun {{ $portal['peran'] }}?</span>
            <a href="{{ route($portal['rute_daftar']) }}" class="link-atelier ms-1" style="font-size: 0.74rem;">
                Daftar Akun
            </a>
        </div>
    </form>
@endsection
