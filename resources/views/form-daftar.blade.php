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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                            <a class="nav-link" href="#hero" style="font-size: 15px;">Beranda |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#1" style="font-size: 15px;">Tentang |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#2" style="font-size: 15px;">Manfaat |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#3" style="font-size: 15px;">Alur |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#4" style="font-size: 15px;">Lokasi |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#5" style="font-size: 15px;">Kontak |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('login') }}" style="font-size: 15px;">Login</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section id="form" class="d-flex align-items-center mt-5">
        <div class="container">
            <form action="{{ route('daftar-donor.store') }}" method="POST">
                @csrf
                <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select class="form-select" name="jenis_kelamin" required>
                <option value="">Pilih jenis kelamin</option>
                <option>Laki-laki</option>
                <option>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tempat, Tanggal Lahir</label>
            <input type="text" class="form-control" name="ttl" placeholder="Contoh: Jakarta, 1 Januari 1990" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea class="form-control" rows="3" name="alamat" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" placeholder="" required>
        </div>
         <div class="mb-3">
            <label class="form-label">No Handphone</label>
            <input type="number" class="form-control" name="noHp" placeholder="Masukkan nomor telepon atau HP" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Golongan Darah</label>
            <select class="form-select" name="golongan_darah" required>
                <option value="">Pilih golongan darah</option>
                <option>A</option>
                <option>B</option>
                <option>AB</option>
                <option>O</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Berat Badan (kg)</label>
            <input type="number" class="form-control" name="berat_badan" placeholder="Masukkan berat badan" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Riwayat Kesehatan (jika ada)</label>
            <textarea class="form-control" name="riwayat_kesehata" rows="3"></textarea>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" name="pernyataan" type="checkbox" required>
            <label class="form-check-label">
                Saya menyatakan bahwa data yang saya isi adalah benar dan bersedia secara sukarela untuk mendonorkan darah melalui PMI.
            </label>
        </div>

        <button type="submit" class="btn btn-danger">Daftar</button>
            </form>
        </div>
    </section>

    <footer id="footer">
        <div class="container footer-bottom clearfix">
            <div class="credits">Designed by Ghiyats Rafa</div>
            <div class="copyright">
                Copyright
                <strong><span>NadiKita</span></strong>
                - &nbsp;All Rights Reserved
            </div>
        </div>
    </footer>
@if(session('success'))
    <script>
       Swal.fire({
            title: "Berhasil!",
            text: "Data berhasil disimpan.",
            icon: "success"
        }).then(() => {
            window.location.href = '/';
        });
    </script>
@endif
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>