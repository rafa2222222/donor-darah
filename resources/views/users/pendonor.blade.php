<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title>NadiKita</title>
    <link rel="shortcut icon" href="{{ asset('user/assets/img/fav3.png') }}">
    <meta content="" name="description" />
    <meta content="" name="keywords" />
    <link href="{{ asset('user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('user/assets/css/style.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('user/script.js') }}">
</head>

<body>
    <header style="font-family: 'Poppins', sans-serif" id="header" class="fixed-top">
        <nav class="navbar fixed-top navbar-expand-lg navbar-light bg-light p-md-3">
            <div class="container">
                <h1 class="logo">
                    <a class="judul" href="#"><img class="image" src="{{ asset('user/assets/img/logo.svg') }}" width="42px" style="padding: 0px" />
                        NadiKita
                    </a>
                </h1>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="mx-auto"></div>
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('utama') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route('pendonor') }}">Daftar Pendonor</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('stok') }}">Stok Darah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('daftar') }}">Daftar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('pengambilan') }}">Jadwal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/logout">Logout</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section id="hero">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabel Data Stok Darah
            <p class="mt-3">
                <a href="{{ Route('create-pen') }}" type="button" class="btn btn-sm btn-primary">Tambah Stok Darah</a>
            </p>
        </div>
        <div class="card-body" style="background-color: #fff;">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Golongan Darah</th>
                        <th>WB</th>
                        <th>PRC</th>
                        <th>TC</th>
                        <th>FFP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </section>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>