@extends('layout.autentikasi')

@section('judul', 'Lupa Kata Sandi ' . ucfirst($portal['peran']) . ' — Kafeina')
@section('lencana_portal', $portal['lencana'])
@section('keterangan_halaman', $portal['subjudul_lupa'])

@section('konten')
    <form action="{{ route($portal['rute_lupa_proses']) }}" method="POST" autocomplete="off">
        @csrf

        <x-input-username
            id="username_lupa"
            label="Username {{ ucfirst($portal['peran']) }}"
            :placeholder="$portal['placeholder_username']"
            peringatanId="peringatan-angka-lupa"
            :autofocus="true"
        />

        <div class="mb-2">
            <div class="form-label-atelier">
                <span>Email Terdaftar</span>
            </div>
            <input type="email"
                   name="email"
                   id="email_lupa"
                   class="form-control-atelier w-100 @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="nama@kedai.com"
                   autocomplete="off"
                   required>
            @error('email')
                <div class="text-danger mt-1" style="font-size: 0.68rem;">
                    <i class="bi bi-x-circle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <x-input-sandi
            id="kata_sandi_baru"
            name="kata_sandi_baru"
            label="Kata Sandi Baru"
            placeholder="Minimal 8 karakter baru"
            ikonId="ikon_mata_baru"
            catatanKanan="Min. 8 karakter"
            marginBottom="mb-2"
        />

        <x-input-sandi
            id="kata_sandi_baru_konfirmasi"
            name="kata_sandi_baru_confirmation"
            label="Konfirmasi Kata Sandi Baru"
            placeholder="Ulangi kata sandi baru"
            ikonId="ikon_mata_baru_konfirmasi"
            marginBottom="mb-3"
        />

        <button type="submit" class="btn-atelier-submit mb-3">
            <span>PERBARUI KATA SANDI</span>
            <i class="bi bi-check2-circle"></i>
        </button>

        <div class="text-center pt-2 border-top border-soft">
            <span class="text-muted" style="font-size: 0.74rem;">Ingat kata sandi Anda?</span>
            <a href="{{ route($portal['rute_masuk']) }}" class="link-atelier ms-1" style="font-size: 0.74rem;">
                Kembali Masuk
            </a>
        </div>
    </form>
@endsection
