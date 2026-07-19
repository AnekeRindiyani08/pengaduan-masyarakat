<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Masyarakat</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">

            <span class="navbar-brand mb-0 h1">

                <i class="bi bi-megaphone-fill"></i>

                Sistem Pengaduan Masyarakat

            </span>

        </div>
    </nav>

    <div class="container-fluid">

        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 bg-white border-end vh-100 p-3">

                <h5 class="mb-4">Menu</h5>

                <div class="list-group">

                    <a href="/"
                        class="list-group-item list-group-item-action">

                        🏠 Beranda

                    </a>

                    <a href="/pengaduan/create"
                        class="list-group-item list-group-item-action">

                        📝 Buat Pengaduan

                    </a>

                    <a href="/lacak"
                        class="list-group-item list-group-item-action">

                        🔍 Lacak Pengaduan

                    </a>

                    <a href="/survei"
                        class="list-group-item list-group-item-action">

                        ⭐ Survei

                    </a>

                </div>

            </div>

            <!-- Isi -->
            <div class="col-md-9 col-lg-10 p-4">

                @yield('content')

            </div>

        </div>

    </div>

</body>

</html>