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
                            <a class="nav-link" href="{{ url('pendonor') }}">Daftar Pendonor</a>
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


    <div class="kotak" style="margin-top: 150px">
        <div class="container">

            {{-- form --}}
            <form action="" method="post">
                @csrf
                <label for="gol_darah">Golongan Darah:</label>
                <input type="text" id="gol_darah" name="gol_darah" required>

                <label for="jenis_darah">Jenis Darah:</label>
                <input type="text" id="jenis_darah" name="jenis_darah" required>

                <button type="submit" name="submit">Kirim</button>
            </form>

            {{-- table --}}
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pengambilan</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Golongan Darah</th>
                        <th>Jenis Darah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1 ?>
                    @foreach ($data as $item)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->user->nik }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->gol_darah }}</td>
                        <td>{{ $item->jenis_darah }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <footer id="footer">
        <div class="container footer-bottom clearfix">
            <div class="credits">Designed by Ghiyats Rafa</div>
            <div class="copyright">
                Copyright
                <strong><span>©NadiKita</span></strong>
                - &nbsp;All Rights Reserved
            </div>
        </div>
    </footer>

    <script>
    </script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>