@extends('layout.dasbor')

@section('judul', 'Produk & Stok — Kafeina')
@section('judul_halaman', 'Produk & Manajemen Stok')
@section('subjudul_halaman', 'Kelola menu kedai, harga jual, status ketersediaan, dan penyesuaian stok')

@section('konten')
    <!-- Bar Pencarian & Tombol Tambah -->
    <div class="card-atelier p-3 bg-white mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <form action="{{ route('admin.produk') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <select name="kategori_id" class="form-control-atelier" style="width: auto;">
                    <option value="">Semua Kategori</option>
                    @foreach($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <input type="text" name="cari" class="form-control-atelier" style="width: 220px;" value="{{ request('cari') }}" placeholder="Cari nama menu...">
                <button type="submit" class="btn-luxury-dark btn-luxury-sm">Filter</button>
                @if(request()->filled('kategori_id') || request()->filled('cari'))
                    <a href="{{ route('admin.produk') }}" class="btn-luxury-outline btn-luxury-sm">Reset</a>
                @endif
            </form>

            <button type="button" class="btn-luxury-dark btn-luxury-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                <i class="bi bi-plus-lg"></i>
                <span>TAMBAH PRODUK</span>
            </button>
        </div>
    </div>

    <!-- Tabel Daftar Produk -->
    <div class="card-atelier p-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                    <tr>
                        <th>Menu Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Stok Min</th>
                        <th>Satuan</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarProduk as $produk)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $produk->nama_produk }}</td>
                            <td>
                                <span class="badge bg-card-alt text-dark border border-soft">{{ $produk->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="text-end fw-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $produk->stok <= $produk->stok_minimum ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success' }} fw-semibold">
                                    {{ $produk->stok }}
                                </span>
                            </td>
                            <td class="text-center text-muted">{{ $produk->stok_minimum }}</td>
                            <td class="text-muted">{{ ucfirst($produk->satuan) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $produk->status === 'aktif' ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }}">
                                    {{ strtoupper($produk->status) }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Sesuaikan Stok"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalStok{{ $produk->id }}">
                                    <i class="bi bi-box-seam"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="Ubah Produk"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalUbahProduk{{ $produk->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalKonfirmasiHapus"
                                        data-url="{{ route('admin.produk.hapus', $produk) }}"
                                        data-judul="Hapus Produk"
                                        data-pesan="Apakah Anda yakin ingin menghapus menu produk &quot;{{ $produk->nama_produk }}&quot;?"
                                        title="Hapus Produk">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada produk yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Produk -->
    <div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom border-soft">
                    <h6 class="modal-title font-serif fw-bold">Tambah Produk Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('admin.produk.simpan') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label-atelier">Kategori</label>
                            <select name="kategori_id" class="form-control-atelier w-100" required>
                                @foreach($daftarKategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label-atelier">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control-atelier w-100" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label-atelier">Harga Jual (Rp)</label>
                                <input type="number" name="harga" min="0" class="form-control-atelier w-100" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label-atelier">Satuan</label>
                                <input type="text" name="satuan" class="form-control-atelier w-100" placeholder="gelas / porsi / botol" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label-atelier">Stok Awal</label>
                                <input type="number" name="stok" min="0" value="0" class="form-control-atelier w-100" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label-atelier">Stok Minimum</label>
                                <input type="number" name="stok_minimum" min="0" value="5" class="form-control-atelier w-100" required>
                            </div>
                        </div>
                        <div>
                            <label class="form-label-atelier">Status</label>
                            <select name="status" class="form-control-atelier w-100" required>
                                <option value="aktif">Aktif</option>
                                <option value="tidak aktif">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-soft">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-luxury-dark btn-luxury-sm">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Per Produk (Sesuaikan Stok & Ubah Produk) -->
    @foreach($daftarProduk as $produk)
        <!-- Modal Sesuaikan Stok -->
        <div class="modal fade" id="modalStok{{ $produk->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom border-soft">
                        <h6 class="modal-title font-serif fw-bold">Penyesuaian Stok — {{ $produk->nama_produk }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('admin.produk.stok', $produk) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-light border border-soft py-2 px-3 mb-2" style="font-size: 0.78rem;">
                                Stok saat ini: <strong>{{ $produk->stok }} {{ $produk->satuan }}</strong>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label-atelier">Jenis Mutasi</label>
                                    <select name="jenis" class="form-control-atelier w-100" required>
                                        <option value="masuk">Stok Masuk (+)</option>
                                        <option value="keluar">Stok Keluar (-)</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label-atelier">Jumlah</label>
                                    <input type="number" name="jumlah" min="1" value="1" class="form-control-atelier w-100" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label-atelier">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control-atelier w-100" placeholder="Contoh: Restok bahan harian" required>
                            </div>
                        </div>
                        <div class="modal-footer border-top border-soft">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn-luxury-dark btn-luxury-sm">Simpan Mutasi Stok</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Ubah Produk -->
        <div class="modal fade" id="modalUbahProduk{{ $produk->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom border-soft">
                        <h6 class="modal-title font-serif fw-bold">Ubah Produk</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('admin.produk.perbarui', $produk) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-2">
                                <label class="form-label-atelier">Kategori</label>
                                <select name="kategori_id" class="form-control-atelier w-100" required>
                                    @foreach($daftarKategori as $kat)
                                        <option value="{{ $kat->id }}" {{ $produk->kategori_id == $kat->id ? 'selected' : '' }}>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label-atelier">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control-atelier w-100" value="{{ $produk->nama_produk }}" required>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label-atelier">Harga Jual (Rp)</label>
                                    <input type="number" name="harga" min="0" class="form-control-atelier w-100" value="{{ (int) $produk->harga }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label-atelier">Satuan</label>
                                    <input type="text" name="satuan" class="form-control-atelier w-100" value="{{ $produk->satuan }}" required>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label-atelier">Stok Minimum</label>
                                    <input type="number" name="stok_minimum" min="0" class="form-control-atelier w-100" value="{{ $produk->stok_minimum }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label-atelier">Status</label>
                                    <select name="status" class="form-control-atelier w-100" required>
                                        <option value="aktif" {{ $produk->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="tidak aktif" {{ $produk->status === 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </div>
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
