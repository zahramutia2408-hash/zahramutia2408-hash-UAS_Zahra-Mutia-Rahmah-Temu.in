<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('images/logo-temu.jpeg') }}" alt="Logo Temu.in"
                style="max-width: 220px; border-radius: 50%;">
            <h1 class="sitename">Temu.in</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>

                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        Katalog
                    </a>
                </li>


                <li>
                    <a href="{{ route('reports.create') }}"
                        class="{{ request()->routeIs('reports.create') ? 'active' : '' }}">
                        Buat Laporan
                    </a>
                </li>


                <li class="dropdown">
                    <a href="#">
                        <span>Riwayat</span>
                        <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="{{ route('reports.my') }}"
                                class="{{ request()->routeIs('reports.my') ? 'active' : '' }}">
                                Riwayat Laporan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('history.index') }}"
                                class="{{ request()->routeIs('history.index') ? 'active' : '' }}">
                                Riwayat Klaim
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('profile.show') }}"
                        class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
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
