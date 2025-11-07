<aside id="sidebar">
    <h1>Bengkel <br> Wahyu Putra</h1>
    <div class="nav-dash">
        <a href="{{ route('admin.home') }}" class="@if (request()->routeIs('admin.home')) active @endif">
            <i class="fas fa-house"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.services') }}" class="@if (request()->routeIs('admin.services')) active @endif">
            <i class="fas fa-screwdriver-wrench"></i>
            Layanan
        </a>

        <a href="{{ route('admin.customers') }}" class="@if (request()->routeIs('admin.customers')) active @endif">
            <i class="fas fa-users"></i>
            Pelanggan
        </a>

        <a href="{{ route('admin.orders') }}" class="@if (request()->routeIs('admin.orders')) active @endif">
            <i class="fas fa-bag-shopping"></i>
            Pemesanan
        </a>

        <a href="{{ route('admin.ordersItem') }}" class="@if (request()->routeIs('admin.ordersItem')) active @endif">
            <i class="fas fa-list"></i>
            Pemesanan Item
        </a>

        <a href="{{ route('admin.offers') }}" class="@if (request()->routeIs('admin.offers')) active @endif">
            <i class="fas fa-envelope"></i>
            Penawaran
        </a>

        <a href="{{ route('admin.nego') }}" class="@if (request()->routeIs('admin.nego')) active @endif">
            <i class="fas fa-handshake"></i>
            Negosiasi Penawaran
        </a>

        <a href="{{ route('admin.payments') }}" class="@if (request()->routeIs('admin.payments')) active @endif">
            <i class="fas fa-money-bill"></i>
            Pembayaran
        </a>

        <!-- <a href="# penilaian/" class="">
            <i class="fas fa-comment"></i>
            Penilaian
        </a> -->

        <!-- <a href="# settings/" class="">
            <i class="fas fa-gear"></i>
            Settings
        </a> -->
    </div>
</aside>
<div id="sideBarIcon" onclick="closeSideBar()">
    <i class="fa-solid fa-chevron-left"></i>
</div>