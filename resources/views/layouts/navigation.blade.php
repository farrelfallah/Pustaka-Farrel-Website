
<nav class="navbar navbar-expand-lg navbar-dark sticky-top"
     style="background-color: #21182e; border-bottom: 1px solid #49365e;">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold"
           href="{{ route('buku.index') }}"
           style="color: #c5a1ed;">

            <i class="bi bi-book-half me-2"></i>
            PustakaFarrel
        </a>

        <!-- TOMBOL MENU HP -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka menu">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU NAVBAR -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a class="nav-link text-white"
                       href="{{ route('buku.index') }}">
                        <i class="bi bi-house-door me-1"></i>
                        Beranda
                    </a>
                </li>

                <!-- BACA NANTI -->
                <li class="nav-item">
                    <a class="nav-link text-white"
                       href="{{ route('koleksi.index') }}">
                        <i class="bi bi-bookmark me-1"></i>
                        Baca Nanti
                    </a>
                </li>

                <!-- PEMINJAMAN -->
                <li class="nav-item">
                    <a class="nav-link text-white"
                       href="{{ route('peminjaman.index') }}">
                        <i class="bi bi-journal-bookmark me-1"></i>
                        Peminjaman
                    </a>
                </li>

                <!-- PROFIL -->
                <li class="nav-item">
                    <a class="nav-link text-white"
                       href="{{ route('profile.edit') }}">
                        <i class="bi bi-person-circle me-1"></i>
                        Profil
                    </a>
                </li>

                <!-- LOGIN / LOGOUT -->
                @auth
                    <li class="nav-item ms-lg-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}"
                           class="btn btn-outline-light btn-sm">
                            Login
                        </a>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>
