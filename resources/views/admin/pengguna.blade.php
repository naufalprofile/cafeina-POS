@extends('layout.dasbor')

@section('judul', 'Pengguna Staf — Kafeina')
@section('judul_halaman', 'Kelola Pengguna Staf')
@section('subjudul_halaman', 'Daftar akun Administrator dan Kasir pada tabel pengguna')

@section('konten')
    <div class="row g-4">
        <!-- Tambah Pengguna -->
        <div class="col-lg-4">
            <div class="card-atelier p-3 bg-white">
                <h6 class="font-serif fw-bold mb-3 pb-2 border-bottom border-soft">Tambah Akun Staf</h6>

                <form action="{{ route('admin.pengguna.simpan') }}" method="POST" autocomplete="off">
                    @csrf
                    <x-input-username
                        id="nama_staf_baru"
                        name="nama"
                        label="Nama Pengguna (Huruf)"
                        placeholder="Contoh: Barista Raka"
                        peringatanId="peringatan-angka-admin-pengguna"
                    />

                    <div class="mb-2">
                        <label for="email_staf" class="form-label-atelier">Alamat Email</label>
                        <input type="email" name="email" id="email_staf" class="form-control-atelier w-100" value="{{ old('email') }}" placeholder="staf@kedai.com" required>
                    </div>

                    <div class="mb-2">
                        <label for="peran_staf" class="form-label-atelier">Peran</label>
                        <select name="peran" id="peran_staf" class="form-control-atelier w-100" required>
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <x-input-sandi
                        id="kata_sandi_staf"
                        name="kata_sandi"
                        label="Kata Sandi"
                        placeholder="Minimal 8 karakter"
                        ikonId="ikon_mata_staf"
                        marginBottom="mb-3"
                    />

                    <button type="submit" class="btn-atelier-submit">
                        <i class="bi bi-person-plus"></i>
                        <span>TAMBAH PENGGUNA</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Daftar Pengguna -->
        <div class="col-lg-8">
            <div class="card-atelier p-3 bg-white">
                <h6 class="font-serif fw-bold mb-3 pb-2 border-bottom border-soft">Daftar Akun Terdaftar ({{ $daftarPengguna->count() }})</h6>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                            <tr>
                                <th>Nama Pengguna</th>
                                <th>Email</th>
                                <th class="text-center">Peran</th>
                                <th>Terdaftar</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftarPengguna as $user)
                                <tr>
                                    <td class="fw-semibold text-dark">
                                        {{ $user->nama }}
                                        @if($user->id === auth()->id())
                                            <span class="badge bg-success bg-opacity-10 text-success ms-1" style="font-size: 0.62rem;">Anda</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $user->email }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $user->isAdmin() ? 'bg-dark text-white' : 'bg-card-alt text-dark border border-soft' }}" style="font-size: 0.66rem;">
                                            {{ strtoupper($user->peran) }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="text-end">
                                        @if($user->id !== auth()->id())
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalKonfirmasiHapus"
                                                    data-url="{{ route('admin.pengguna.hapus', $user) }}"
                                                    data-judul="Hapus Akun Staf"
                                                    data-pesan="Apakah Anda yakin ingin menghapus akun staf &quot;{{ $user->nama }}&quot;?"
                                                    title="Hapus Akun">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
