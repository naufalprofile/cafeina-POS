@extends('layout.autentikasi')

@section('judul', 'Daftar ' . ucfirst($portal['peran']) . ' — Kafeina')
@section('lencana_portal', $portal['lencana'])
@section('keterangan_halaman', $portal['subjudul_daftar'])

@section('konten')
    <form action="{{ route($portal['rute_daftar_proses']) }}" method="POST" autocomplete="off">
        @csrf

        <x-input-username
            id="username_daftar"
            label="Username {{ ucfirst($portal['peran']) }}"
            :placeholder="$portal['placeholder_username']"
            peringatanId="peringatan-angka-daftar"
            :autofocus="true"
        />

        <div class="mb-2">
            <div class="form-label-atelier">
                <span>Alamat Email</span>
            </div>
            <input type="email"
                   name="email"
                   id="email_daftar"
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
            id="kata_sandi_daftar"
            name="kata_sandi"
            label="Kata Sandi"
            placeholder="Minimal 8 karakter"
            ikonId="ikon_mata_daftar"
            catatanKanan="Min. 8 karakter"
            marginBottom="mb-2"
        />

        <x-input-sandi
            id="kata_sandi_konfirmasi"
            name="kata_sandi_confirmation"
            label="Konfirmasi Kata Sandi"
            placeholder="Ulangi kata sandi"
            ikonId="ikon_mata_konfirmasi"
            marginBottom="mb-3"
        />

        <button type="submit" class="btn-atelier-submit mb-3">
            <span>DAFTAR {{ strtoupper($portal['peran']) }}</span>
            <i class="bi bi-person-plus"></i>
        </button>

        <div class="text-center pt-2 border-top border-soft">
            <span class="text-muted" style="font-size: 0.74rem;">Sudah memiliki akun {{ $portal['peran'] }}?</span>
            <a href="{{ route($portal['rute_masuk']) }}" class="link-atelier ms-1" style="font-size: 0.74rem;">
                Masuk di sini
            </a>
        </div>
    </form>
@endsection
