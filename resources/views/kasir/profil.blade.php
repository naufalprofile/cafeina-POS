@extends('layout.dasbor')

@section('judul', 'Profil Saya — Kafeina')
@section('judul_halaman', 'Profil Akun Kasir')
@section('subjudul_halaman', 'Kelola nama lengkap, alamat email, dan kata sandi akun Anda')

@section('konten')
    <div class="row g-4 align-items-start">
        <!-- Kartu Data Diri & Informasi Peran Terkunci -->
        <div class="col-lg-6">
            <div class="card-atelier p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom border-soft">
                    <div>
                        <h6 class="font-serif fw-bold mb-0">Informasi Profil Kasir</h6>
                        <span class="text-muted" style="font-size: 0.72rem;">Perbarui nama lengkap dan alamat email Anda</span>
                    </div>
                    <span class="badge bg-dark text-white px-2 py-1 text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.08em;">
                        {{ strtoupper($pengguna->peran) }}
                    </span>
                </div>

                <!-- Informasi Pembatasan Hak Akses -->
                <div class="p-2 px-3 mb-3 rounded border border-soft bg-card-alt d-flex align-items-start gap-2" style="font-size: 0.74rem;">
                    <i class="bi bi-lock-fill text-dark mt-1 flex-shrink-0"></i>
                    <div class="text-muted">
                        <strong class="text-dark">Peran &amp; Hak Akses Terkunci:</strong>
                        Akun Anda terdaftar sebagai <strong class="text-dark">Kasir Kedai</strong>. Perubahan peran, hak akses sistem, maupun penghapusan akun hanya dapat dilakukan oleh Administrator.
                    </div>
                </div>

                <form action="{{ route('kasir.profil.perbarui') }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <x-input-username
                        id="profil_nama"
                        name="nama"
                        label="Nama Lengkap"
                        :value="$pengguna->nama"
                        placeholder="Masukkan nama lengkap (huruf saja)"
                        peringatanId="peringatan-angka-profil"
                    />

                    <div class="mb-3">
                        <div class="form-label-atelier">
                            <span>Alamat Email</span>
                        </div>
                        <input type="email"
                               name="email"
                               id="profil_email"
                               class="form-control-atelier w-100 @error('email') is-invalid @enderror"
                               value="{{ old('email', $pengguna->email) }}"
                               placeholder="nama@kedai.com"
                               required>
                        @error('email')
                            <div class="text-danger mt-1" style="font-size: 0.68rem;">
                                <i class="bi bi-x-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-label-atelier">
                            <span>Peran Akun</span>
                            <span class="text-muted fw-normal" style="font-size: 0.62rem;">Tidak dapat diubah</span>
                        </div>
                        <input type="text"
                               class="form-control-atelier w-100 bg-light text-muted"
                               value="{{ ucfirst($pengguna->peran) }}"
                               disabled
                               readonly>
                    </div>

                    <button type="submit" class="btn-atelier-submit">
                        <i class="bi bi-check2-circle"></i>
                        <span>SIMPAN PERUBAHAN PROFIL</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Kartu Ganti Kata Sandi dengan Verifikasi Sandi Lama -->
        <div class="col-lg-6">
            <div class="card-atelier p-4 bg-white">
                <div class="pb-3 mb-3 border-bottom border-soft">
                    <h6 class="font-serif fw-bold mb-0">Keamanan &amp; Kata Sandi</h6>
                    <span class="text-muted" style="font-size: 0.72rem;">Masukkan kata sandi lama untuk mengganti kata sandi akun Anda</span>
                </div>

                <form action="{{ route('kasir.profil.sandi') }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <x-input-sandi
                        id="kata_sandi_lama"
                        name="kata_sandi_lama"
                        label="Kata Sandi Lama"
                        placeholder="Masukkan kata sandi saat ini"
                        ikonId="ikon_sandi_lama"
                        marginBottom="mb-2"
                    />

                    <x-input-sandi
                        id="kata_sandi_baru"
                        name="kata_sandi_baru"
                        label="Kata Sandi Baru"
                        placeholder="Minimal 8 karakter baru"
                        ikonId="ikon_sandi_baru"
                        catatanKanan="Min. 8 karakter"
                        marginBottom="mb-2"
                    />

                    <x-input-sandi
                        id="kata_sandi_baru_konfirmasi"
                        name="kata_sandi_baru_confirmation"
                        label="Konfirmasi Kata Sandi Baru"
                        placeholder="Ulangi kata sandi baru"
                        ikonId="ikon_sandi_baru_konfirmasi"
                        marginBottom="mb-3"
                    />

                    <button type="submit" class="btn-atelier-submit">
                        <i class="bi bi-shield-lock"></i>
                        <span>PERBARUI KATA SANDI</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
