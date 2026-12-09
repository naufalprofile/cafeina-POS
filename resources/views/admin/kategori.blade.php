@extends('layout.dasbor')

@section('judul', 'Kategori Menu — Kafeina')
@section('judul_halaman', 'Kategori Menu')
@section('subjudul_halaman', 'Kelola pengelompokan sajian kopi, non-kopi, dan makanan kedai')

@section('konten')
    <div class="row g-4">
        <!-- Form Tambah Kategori -->
        <div class="col-lg-4">
            <div class="card-atelier p-3 bg-white">
                <h6 class="font-serif fw-bold mb-3 pb-2 border-bottom border-soft">Tambah Kategori Baru</h6>

                <form action="{{ route('admin.kategori.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label for="nama_kategori" class="form-label-atelier">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control-atelier w-100" value="{{ old('nama_kategori') }}" placeholder="Contoh: Pastry" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label-atelier">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control-atelier w-100" placeholder="Keterangan singkat kategori">{{ old('deskripsi') }}</textarea>
                    </div>
                    <button type="submit" class="btn-atelier-submit">
                        <i class="bi bi-plus-circle"></i>
                        <span>SIMPAN KATEGORI</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Kategori -->
        <div class="col-lg-8">
            <div class="card-atelier p-3 bg-white">
                <h6 class="font-serif fw-bold mb-3 pb-2 border-bottom border-soft">Daftar Kategori ({{ $daftarKategori->count() }})</h6>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th class="text-center">Jumlah Produk</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarKategori as $kat)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $kat->nama_kategori }}</td>
                                    <td class="text-muted">{{ $kat->deskripsi ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-card-alt text-dark border border-soft">{{ $kat->produk_count }}</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalUbahKategori{{ $kat->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalKonfirmasiHapus"
                                                data-url="{{ route('admin.kategori.hapus', $kat) }}"
                                                data-judul="Hapus Kategori"
                                                data-pesan="Apakah Anda yakin ingin menghapus kategori &quot;{{ $kat->nama_kategori }}&quot;?"
                                                title="Hapus Kategori">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ubah Kategori -->
    @foreach($daftarKategori as $kat)
        <div class="modal fade" id="modalUbahKategori{{ $kat->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom border-soft">
                        <h6 class="modal-title font-serif fw-bold">Ubah Kategori</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('admin.kategori.perbarui', $kat) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-2">
                                <label class="form-label-atelier">Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control-atelier w-100" value="{{ $kat->nama_kategori }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label-atelier">Deskripsi</label>
                                <textarea name="deskripsi" rows="3" class="form-control-atelier w-100">{{ $kat->deskripsi }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top border-soft">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-luxury-dark btn-luxury-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
