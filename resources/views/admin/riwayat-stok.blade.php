@extends('layout.dasbor')

@section('judul', 'Riwayat Stok — Kafeina')
@section('judul_halaman', 'Riwayat Pergerakan Stok')
@section('subjudul_halaman', 'Catatan lengkap stok masuk (restok) dan stok keluar (penjualan/penyesuaian)')

@section('konten')
    <div class="card-atelier p-3 bg-white mb-4">
        <form action="{{ route('admin.riwayat-stok') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <select name="jenis" class="form-control-atelier" style="width: auto;">
                <option value="">Semua Mutasi</option>
                <option value="masuk" {{ request('jenis') === 'masuk' ? 'selected' : '' }}>Stok Masuk</option>
                <option value="keluar" {{ request('jenis') === 'keluar' ? 'selected' : '' }}>Stok Keluar</option>
            </select>
            <button type="submit" class="btn-luxury-dark btn-luxury-sm">Filter</button>
            @if(request()->filled('jenis'))
                <a href="{{ route('admin.riwayat-stok') }}" class="btn-luxury-outline btn-luxury-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="card-atelier p-3 bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                    <tr>
                        <th>Waktu</th>
                        <th>Menu Produk</th>
                        <th>Jenis</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Stok Sebelum</th>
                        <th class="text-center">Stok Sesudah</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarRiwayat as $riwayat)
                        <tr>
                            <td class="text-muted">{{ $riwayat->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="fw-semibold text-dark">{{ $riwayat->produk->nama_produk ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $riwayat->jenis === 'masuk' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                    {{ strtoupper($riwayat->jenis) }}
                                </span>
                            </td>
                            <td class="text-center fw-bold">{{ $riwayat->jumlah }}</td>
                            <td class="text-center text-muted">{{ $riwayat->stok_sebelum }}</td>
                            <td class="text-center fw-bold text-dark">{{ $riwayat->stok_sesudah }}</td>
                            <td>{{ $riwayat->pengguna->nama ?? '-' }}</td>
                            <td class="text-muted small">{{ $riwayat->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada catatan riwayat stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $daftarRiwayat->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
