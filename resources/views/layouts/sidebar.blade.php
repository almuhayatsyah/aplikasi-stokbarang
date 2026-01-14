<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="app-brand demo" style="padding: 1.5rem 1rem;">
        <a href="{{ route('dashboard') }}" class="app-brand-link" style="display: flex; align-items: center; gap: 0.5rem;">
            <div style="background: rgba(255,255,255,0.2); padding: 0.5rem; border-radius: 8px; backdrop-filter: blur(10px);">
                <img src="{{ asset('favicon.png') }}" alt="Logo" style="width: 2rem; height: 2rem;">
            </div>
            <span class="app-brand-text demo menu-text fw-bolder" style="color: white; font-size: 1.25rem;">Kasir Digital</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none" style="color: white;">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1" style="padding-top: 1rem !important;">
        <!-- Dashboard -->
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="margin-bottom: 0.25rem;">
            <a href="{{ route('dashboard') }}" class="menu-link" style="border-radius: 8px; margin: 0 0.75rem; padding: 0.75rem 1rem; transition: all 0.3s; {{ request()->routeIs('dashboard') ? 'background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);' : '' }}">
                <i class="menu-icon fas fa-chart-line" style="color: white; font-size: 1.25rem;"></i>
                <div data-i18n="Dashboard" style="color: white; font-weight: 500;">Dashboard</div>
            </a>
        </li>

        <!-- Inventori -->
        <li class="menu-header small text-uppercase" style="margin-top: 1.5rem; padding: 0.5rem 1.5rem;">
            <span class="menu-header-text" style="color: rgba(255,255,255,0.7); font-weight: 600; letter-spacing: 1px;">MANAJEMEN STOK</span>
        </li>

        <li class="menu-item {{ request()->routeIs('products.*') ? 'active' : '' }}" style="margin-bottom: 0.25rem;">
            <a href="{{ route('products.index') }}" class="menu-link" style="border-radius: 8px; margin: 0 0.75rem; padding: 0.75rem 1rem; transition: all 0.3s; {{ request()->routeIs('products.*') ? 'background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);' : '' }}">
                <i class="menu-icon fas fa-boxes" style="color: white; font-size: 1.25rem;"></i>
                <div data-i18n="Produk" style="color: white; font-weight: 500;">Daftar Produk</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('stock.*') ? 'active' : '' }}" style="margin-bottom: 0.25rem;">
            <a href="{{ route('stock.in') }}" class="menu-link" style="border-radius: 8px; margin: 0 0.75rem; padding: 0.75rem 1rem; transition: all 0.3s; {{ request()->routeIs('stock.*') ? 'background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);' : '' }}">
                <i class="menu-icon fas fa-truck-loading" style="color: white; font-size: 1.25rem;"></i>
                <div data-i18n="Barang Masuk" style="color: white; font-weight: 500;">Barang Masuk</div>
            </a>
        </li>

        <!-- Transaksi -->
        <li class="menu-header small text-uppercase" style="margin-top: 1.5rem; padding: 0.5rem 1.5rem;">
            <span class="menu-header-text" style="color: rgba(255,255,255,0.7); font-weight: 600; letter-spacing: 1px;">PENJUALAN</span>
        </li>

        <li class="menu-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}" style="margin-bottom: 0.25rem;">
            <a href="{{ route('transactions.create') }}" class="menu-link" style="border-radius: 8px; margin: 0 0.75rem; padding: 0.75rem 1rem; transition: all 0.3s; {{ request()->routeIs('transactions.*') ? 'background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);' : '' }}">
                <i class="menu-icon fas fa-shopping-cart" style="color: white; font-size: 1.25rem;"></i>
                <div data-i18n="Transaksi" style="color: white; font-weight: 500;">Transaksi Baru</div>
            </a>
        </li>

        <!-- Laporan -->
        <li class="menu-header small text-uppercase" style="margin-top: 1.5rem; padding: 0.5rem 1.5rem;">
            <span class="menu-header-text" style="color: rgba(255,255,255,0.7); font-weight: 600; letter-spacing: 1px;">LAPORAN</span>
        </li>

        <li class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}" style="margin-bottom: 0.25rem;">
            <a href="{{ route('reports.index') }}" class="menu-link" style="border-radius: 8px; margin: 0 0.75rem; padding: 0.75rem 1rem; transition: all 0.3s; {{ request()->routeIs('reports.*') ? 'background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);' : '' }}">
                <i class="menu-icon fas fa-file-invoice-dollar" style="color: white; font-size: 1.25rem;"></i>
                <div data-i18n="Laporan" style="color: white; font-weight: 500;">Laporan Keuangan</div>
            </a>
        </li>

        <!-- PENGATURAN -->
        <li class="menu-header small text-uppercase" style="margin-top: 1.5rem; padding: 0.5rem 1.5rem;">
            <span class="menu-header-text" style="color: rgba(255,255,255,0.7); font-weight: 600; letter-spacing: 1px;">PENGATURAN</span>
        </li>

        <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}" style="margin-bottom: 0.25rem;">
            <a href="{{ route('users.index') }}" class="menu-link" style="border-radius: 8px; margin: 0 0.75rem; padding: 0.75rem 1rem; transition: all 0.3s; {{ request()->routeIs('users.*') ? 'background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);' : '' }}">
                <i class="menu-icon fas fa-users-cog" style="color: white; font-size: 1.25rem;"></i>
                <div data-i18n="Kelola User" style="color: white; font-weight: 500;">Kelola User</div>
            </a>
        </li>
    </ul>
</aside>
