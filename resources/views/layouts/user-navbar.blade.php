<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
        <a href="{{ route('user.dashboard') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('images/logo-temu.jpeg') }}" alt="Logo Temu.in"
                style="max-width: 220px; border-radius: 50%;">
            <h1 class="sitename">Temu.in</h1>
        </a>
        <nav id="navmenu" class="navmenu">
            <ul>
                <li>
                    <a href="{{ route('user.dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        Katalog
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.reports.create') }}"
                        class="{{ request()->routeIs('user.reports.create') ? 'active' : '' }}">
                        Buat Laporan
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.history.index') }}"
                        class="{{ request()->routeIs('user.history.index') ? 'active' : '' }}">
                        Riwayat
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.profile.show') }}"
                        class="{{ request()->routeIs('user.profile.*') ? 'active' : '' }}">
                        Profil
                    </a>
                </li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-logout w-100">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>
