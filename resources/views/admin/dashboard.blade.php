
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin - PustakaFarrel</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- FONT POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        body {
            background: #180f20;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            background: #21182e;
            min-height: 100vh;
            border-right: 1px solid #49365e;
        }

        .brand {
            color: #c5a1ed;
            font-weight: 800;
            font-size: 21px;
        }

        .sidebar .nav-link {
            color: #d7c6e7;
            padding: 12px 15px;
            margin-bottom: 6px;
            border-radius: 8px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #7952a3;
            color: white;
        }

        .topbar {
            background: #21182e;
            border-bottom: 1px solid #49365e;
        }

        .admin-card {
            background: #281c35;
            border: 1px solid #49365e;
            border-radius: 14px;
            transition: .2s;
        }

        .admin-card:hover {
            border-color: #a77bd4;
            transform: translateY(-3px);
        }

        .admin-icon {
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            background: #49335e;
            color: #d2b0f5;
            font-size: 23px;
        }

        .text-purple {
            color: #c5a1ed;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #ffffff;
            --bs-table-border-color: #49365e;
            margin-bottom: 0;
        }

        .table thead th {
            color: #c5a1ed;
            font-weight: 600;
            background: #30213f;
        }

        .table tbody td {
            color: #d7c6e7;
            vertical-align: middle;
        }

        .content-panel {
            background: #21182e;
            border: 1px solid #49365e;
            border-radius: 14px;
        }

        .btn-purple {
            background: #7952a3;
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: #9469bd;
            color: white;
        }

        .small-muted {
            color: #b9a9ca;
        }

        @media(max-width: 767px) {
            .sidebar {
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #49365e;
            }
        }
    </style>

</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-3 col-lg-2 sidebar p-3">

            <a href="{{ route('admin.dashboard') }}"
               class="text-decoration-none brand d-block mb-4">

                <i class="bi bi-book-half me-2"></i>
                PustakaFarrel
            </a>

            <div class="small-muted small mb-3">
                ADMINISTRATOR
            </div>

            <nav class="nav flex-column">

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link active">
                    <i class="bi bi-grid-fill me-2"></i>
                    Dashboard
                </a>

                <a href="{{ route('buku.index') }}"
                   class="nav-link">
                    <i class="bi bi-book me-2"></i>
                    Data Buku
                </a>

                <a href="#kategori"
                   class="nav-link">
                    <i class="bi bi-tags me-2"></i>
                    Kategori Buku
                </a>

                <a href="{{ route('peminjaman.index') }}"
                   class="nav-link">
                    <i class="bi bi-journal-bookmark me-2"></i>
                    Peminjaman
                </a>

                <a href="#pengguna"
                   class="nav-link">
                    <i class="bi bi-people me-2"></i>
                    Data Pengguna
                </a>

                <a href="{{ route('koleksi.index') }}"
                   class="nav-link">
                    <i class="bi bi-bookmark me-2"></i>
                    Baca Nanti
                </a>

                <hr class="border-secondary">

                <a href="{{ route('buku.index') }}"
                   class="nav-link">
                    <i class="bi bi-house me-2"></i>
                    Kembali ke Website
                </a>

            </nav>

        </aside>


        <!-- KONTEN UTAMA -->
        <main class="col-md-9 col-lg-10 px-0">

            <!-- TOPBAR -->
            <nav class="navbar topbar px-4 py-3">

                <div>
                    <h5 class="text-white mb-0">
                        Dashboard Admin
                    </h5>

                    <small class="small-muted">
                        Panel Pengelolaan PustakaFarrel
                    </small>
                </div>

                <span class="badge rounded-pill bg-secondary px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i>
                    Mode Admin
                </span>

            </nav>


            <!-- ISI DASHBOARD -->
            <div class="p-3 p-lg-4">

                <!-- SAPAAN -->
                <div class="mb-4">

                    <h3 class="fw-bold text-purple">
                        Selamat Datang, Admin!
                    </h3>

                    <p class="small-muted">
                        Kelola data perpustakaan digital PustakaFarrel
                        melalui dashboard ini.
                    </p>

                </div>


                <!-- STATISTIK -->
                <div class="row g-3 mb-4">

                    <!-- TOTAL BUKU -->
                    <div class="col-6 col-xl-3">
                        <div class="admin-card p-3 h-100">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="small-muted mb-2">
                                        Total Buku
                                    </p>

                                    <h3 class="fw-bold mb-0">
                                        {{ $totalBuku }}
                                    </h3>
                                </div>

                                <div class="admin-icon">
                                    <i class="bi bi-book"></i>
                                </div>

                            </div>

                            <a href="{{ route('buku.index') }}"
                               class="small text-purple text-decoration-none mt-3 d-inline-block">
                                Lihat buku
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>
                    </div>


                    <!-- KATEGORI -->
                    <div class="col-6 col-xl-3">
                        <div class="admin-card p-3 h-100">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="small-muted mb-2">
                                        Total Kategori
                                    </p>

                                    <h3 class="fw-bold mb-0">
                                        {{ $totalKategori }}
                                    </h3>
                                </div>

                                <div class="admin-icon">
                                    <i class="bi bi-tags"></i>
                                </div>

                            </div>

                            <a href="#kategori"
                               class="small text-purple text-decoration-none mt-3 d-inline-block">
                                Lihat kategori
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>
                    </div>


                    <!-- PEMINJAMAN -->
                    <div class="col-6 col-xl-3">
                        <div class="admin-card p-3 h-100">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="small-muted mb-2">
                                        Total Peminjaman
                                    </p>

                                    <h3 class="fw-bold mb-0">
                                        {{ $totalPeminjaman }}
                                    </h3>
                                </div>

                                <div class="admin-icon">
                                    <i class="bi bi-journal-bookmark"></i>
                                </div>

                            </div>

                            <a href="{{ route('peminjaman.index') }}"
                               class="small text-purple text-decoration-none mt-3 d-inline-block">
                                Lihat peminjaman
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>
                    </div>


                    <!-- PENGGUNA -->
                    <div class="col-6 col-xl-3">
                        <div class="admin-card p-3 h-100">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="small-muted mb-2">
                                        Total Pengguna
                                    </p>

                                    <h3 class="fw-bold mb-0">
                                        {{ $totalPengguna }}
                                    </h3>
                                </div>

                                <div class="admin-icon">
                                    <i class="bi bi-people"></i>
                                </div>

                            </div>

                            <a href="#pengguna"
                               class="small text-purple text-decoration-none mt-3 d-inline-block">
                                Lihat pengguna
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>
                    </div>

                </div>


                <!-- BACA NANTI -->
                <div class="row g-3 mb-4">

                    <div class="col-lg-6">
                        <div class="admin-card p-3">

                            <div class="d-flex align-items-center gap-3">

                                <div class="admin-icon">
                                    <i class="bi bi-bookmark-heart"></i>
                                </div>

                                <div>
                                    <p class="small-muted mb-1">
                                        Total Koleksi Baca Nanti
                                    </p>

                                    <h4 class="fw-bold mb-0">
                                        {{ $totalBacaNanti }}
                                    </h4>
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="admin-card p-3">

                            <h6 class="text-purple">
                                <i class="bi bi-gear me-2"></i>
                                Manajemen Perpustakaan
                            </h6>

                            <p class="small-muted small mb-2">
                                Akses halaman pengelolaan data perpustakaan.
                            </p>

                            <a href="{{ route('buku.index') }}"
                               class="btn btn-purple btn-sm">
                                Buka Halaman Buku
                            </a>

                        </div>
                    </div>

                </div>


                <!-- TABEL BUKU TERBARU -->
                <div class="content-panel p-3 mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-clock-history text-purple me-2"></i>
                                Buku Terbaru
                            </h5>

                            <small class="small-muted">
                                Lima data buku terbaru dalam database.
                            </small>
                        </div>

                        <a href="{{ route('buku.index') }}"
                           class="btn btn-purple btn-sm">
                            Lihat Semua
                        </a>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Judul Buku</th>
                                    <th>Penulis</th>
                                    <th>Stok</th>
                                    <th>Status Stok</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($bukuTerbaru as $index => $buku)

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td class="fw-semibold">
                                            {{ $buku->judul }}
                                        </td>

                                        <td>
                                            {{ $buku->penulis }}
                                        </td>

                                        <td>
                                            {{ $buku->stok }}
                                        </td>

                                        <td>
                                            @if($buku->stok > 0)
                                                <span class="badge bg-success">
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    Habis
                                                </span>
                                            @endif
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5"
                                            class="text-center py-4">
                                            Belum ada data buku.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                <!-- MODUL KATEGORI -->
                <div class="content-panel p-3 mb-4" id="kategori">

                    <h5 class="fw-bold text-purple mb-2">
                        <i class="bi bi-tags me-2"></i>
                        Modul Kategori Buku
                    </h5>

                    <p class="small-muted mb-0">
                        Jumlah kategori yang tersimpan:
                        <strong>{{ $totalKategori }}</strong>.
                        Modul tambah, edit, dan hapus kategori dapat
                        dihubungkan setelah route pengelolaan kategori dibuat.
                    </p>

                </div>


                <!-- MODUL PENGGUNA -->
                <div class="content-panel p-3 mb-4" id="pengguna">

                    <h5 class="fw-bold text-purple mb-2">
                        <i class="bi bi-people me-2"></i>
                        Modul Data Pengguna
                    </h5>

                    <p class="small-muted mb-0">
                        Jumlah pengguna yang tersimpan:
                        <strong>{{ $totalPengguna }}</strong>.
                        Modul pengelolaan pengguna dapat dikembangkan
                        tanpa membuat akun admin terlebih dahulu.
                    </p>

                </div>


                <!-- FOOTER ADMIN -->
                <div class="text-center small-muted py-3">

                    &copy; {{ date('Y') }} PustakaFarrel.
                    Dashboard Pengelolaan Perpustakaan.

                </div>

            </div>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
