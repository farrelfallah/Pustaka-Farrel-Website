
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PustakaFarrel')</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- FONT POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- CSS TAMBAHAN -->
    <style>
        body {
            background-color: #180f20;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        main {
            min-height: 70vh;
        }

        .navbar {
            min-height: 72px;
        }

        .navbar-brand {
            font-size: 23px;
        }

        .navbar .nav-link {
            padding: 10px 12px;
            font-weight: 500;
        }

        .navbar .nav-link:hover {
            color: #c5a1ed !important;
        }

        .navbar-toggler {
            border-color: #c5a1ed;
        }

        footer {
            color: #b9a9ca;
            border-top: 1px solid #49365e;
        }

        .hero h1,
        .section-title,
        .book-info h5 {
            color: #eadcf8;
        }
    </style>

    @stack('styles')

</head>

<body>

    <!-- NAVBAR -->
    @include('layouts.navigation')

    <!-- KONTEN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="text-center py-4 mt-5">
        <p class="mb-0">
            &copy; {{ date('Y') }} PustakaFarrel.
            Perpustakaan Digital.
        </p>
    </footer>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
