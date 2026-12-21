
<!-- Sidebar Tokosaya -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <!-- Brand -->
    <div class="sidebar-brand">
        <a href="{{ url('/admin') }}" class="brand-link">
            <img
                src="{{ asset('assets/back_office/img/AdminLTELogo.png') }}"
                alt="Tokosaya"
                class="brand-image opacity-75 shadow"
            >
            <span class="brand-text fw-light">Tokosaya Admin</span>
        </a>
    </div>

    <!-- Menu -->
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">

                <li class="nav-header">MENU UTAMA</li>

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ url('/admin') }}"
                       class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Produk -->
                <li class="nav-item">
                    <a href="{{ route('back-office.produk.index') }}"
                       class="nav-link {{ request()->routeIs('back-office.produk.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Produk</p>
                    </a>
                </li>

                <!-- Kategori -->
                <li class="nav-item">
                    <a href="{{ route('back-office.kategori.index') }}"
                       class="nav-link {{ request()->routeIs('back-office.kategori.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <!-- Pesanan -->
                <li class="nav-item">
                    <a href="{{ route('back-office.pesanan.index') }}"
                       class="nav-link {{ request()->routeIs('back-office.pesanan.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-receipt"></i>
                        <p>Pesanan</p>
                    </a>
                </li>

                <li class="nav-header">NOTIFIKASI</li>

                <!-- WhatsApp -->
                <li class="nav-item">
                    <a href="{{ route('back-office.whatsapp.index') }}"
                       class="nav-link {{ request()->routeIs('back-office.whatsapp.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-whatsapp"></i>
                        <p>Riwayat WhatsApp</p>
                    </a>
                </li>

                <!-- Email -->
                <li class="nav-item">
                    <a href="{{ route('back-office.email.index') }}"
                       class="nav-link {{ request()->routeIs('back-office.email.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-envelope"></i>
                        <p>Riwayat Email</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
