<nav class="d-flex flex-column gap-1">
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dasbor') }}" class="dasbor-sidebar-link {{ request()->routeIs('admin.dasbor') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Ringkasan Kedai</span>
        </a>
        <a href="{{ route('admin.produk') }}" class="dasbor-sidebar-link {{ request()->routeIs('admin.produk') ? 'active' : '' }}">
            <i class="bi bi-cup-hot"></i>
            <span>Produk &amp; Stok</span>
        </a>
        <a href="{{ route('admin.kategori') }}" class="dasbor-sidebar-link {{ request()->routeIs('admin.kategori') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>Kategori Menu</span>
        </a>
        <a href="{{ route('admin.penjualan') }}" class="dasbor-sidebar-link {{ request()->routeIs('admin.penjualan*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Laporan Penjualan</span>
        </a>
        <a href="{{ route('admin.riwayat-stok') }}" class="dasbor-sidebar-link {{ request()->routeIs('admin.riwayat-stok') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i>
            <span>Riwayat Stok</span>
        </a>
        <a href="{{ route('admin.pengguna') }}" class="dasbor-sidebar-link {{ request()->routeIs('admin.pengguna') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Pengguna Staf</span>
        </a>
    @else
        <a href="{{ route('kasir.dasbor') }}" class="dasbor-sidebar-link {{ request()->routeIs('kasir.dasbor') ? 'active' : '' }}">
            <i class="bi bi-calculator"></i>
            <span>Terminal Kasir POS</span>
        </a>
        <a href="{{ route('kasir.riwayat') }}" class="dasbor-sidebar-link {{ request()->routeIs('kasir.riwayat') || request()->routeIs('kasir.detail') || request()->routeIs('kasir.struk') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i>
            <span>Riwayat Transaksi</span>
        </a>
        <a href="{{ route('kasir.profil') }}" class="dasbor-sidebar-link {{ request()->routeIs('kasir.profil*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            <span>Profil Saya</span>
        </a>
    @endif
</nav>
