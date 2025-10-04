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
                            <a class="nav-link" href="{{ url('utama') }}" style="font-size: 15px;">Beranda |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ Route('create-pen') }}" style="font-size: 15px;"> Daftar Pendonor | </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('stok') }}" style="font-size: 15px;">Stok Darah |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('pengambilan') }}" style="font-size: 15px;"> Jadwal |</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/logout" style="font-size: 15px;">Logout</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section id="hero" class="d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column pt-4 pt-lg-0 order-2 order-lg-1">
                    <h1>AYO DONOR DARAH!</h1>
                    <h2>Donor darah, selamatkan jiwa, <br />sehatkan raga</h2>  
                </div>
                <div class="col-lg-6 order-1 order-lg-2 hero-img">
                    <img src="{{ asset('user/assets/img/donor.png') }}" class="img-fluid animated" alt="" />
                </div>
            </div>
            <div id="1"></div>
        </div>
    </section>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>