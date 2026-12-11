
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PustakaFarrel - Autentikasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #130d1c, #21182e, #38234d);
            color: #eadcf8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 12px;
        }

        .auth-card {
            background: #21182e;
            border: 1px solid #49365e;
            border-radius: 20px;
            padding: 35px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 35px rgba(0,0,0,.3);
        }

        .brand {
            color: #c5a1ed;
            font-weight: bold;
        }

        .form-label {
            color: #e5d5f5;
        }

        .form-control {
            background: #30243f;
            color: white;
            border: 1px solid #604777;
            padding: 11px;
        }

        .form-control:focus {
            background: #30243f;
            color: white;
            border-color: #b99be5;
            box-shadow: 0 0 0 .2rem rgba(185,155,229,.2);
        }

        .form-control::placeholder {
            color: #aa98bb;
        }

        .btn-purple {
            background: #7952a3;
            color: white;
            border: none;
            padding: 11px;
            border-radius: 9px;
        }

        .btn-purple:hover {
            background: #9469bd;
            color: white;
        }

        a {
            color: #c5a1ed;
            text-decoration: none;
        }

        a:hover {
            color: white;
        }

        .text-muted-custom {
            color: #b9a9ca;
        }
    </style>
</head>

<body>

    <div class="auth-card">

        <div class="text-center mb-4">

            <i class="bi bi-book-half"
               style="font-size:45px;color:#c5a1ed;"></i>

            <h2 class="brand mt-2">PustakaFarrel</h2>

            <p class="text-muted-custom">
                Temukan pengetahuan melalui buku
            </p>

        </div>

        {{ $slot }}

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
