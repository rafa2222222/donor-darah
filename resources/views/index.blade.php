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
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->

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
                            <a class="nav-link" href="#stok-darah" style="font-size: 15px;">Stok Darah |</a>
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

    <section id="hero" class="d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column pt-4 pt-lg-0 order-2 order-lg-1">
                    <h1>AYO DONOR DARAH!</h1>
                    <h2>Donor darah, selamatkan jiwa, <br />sehatkan raga</h2>
                    <a href="{{ Route('form.daftar.donor') }}" class="btn btn-outline-light w-50" style="font-weight: bold;">Donor sekarang !</a>  
                </div>
                <div class="col-lg-6 order-1 order-lg-2 hero-img">
                    <img src="{{ asset('user/assets/img/donor.png') }}" class="img-fluid animated" alt="" />
                </div>
            </div>
            <div id="1"></div>
        </div>
    </section>

    <main id="main">
        <div class="cointainer">
            <div class="polkadot" style="background-image: url(user/assets/img/bgBlur2.png)">
                <section class="glass">
                    <h2 class="judul-1 text-center text-white">Tentang Donor Darah</h2>
                    <div id="tentang">
                        <br />
                        <br />
                        <br />
                        <h3 id="sub-judul">1. Apa yang dimaksud Donor Darah itu?</h3>
                        <hr style="
                    height: 3px;
                    color: black;
                    background-color: rgb(0, 0, 0);
                    " />
                        <p>
                            Donor darah adalah orang yang memberikan darahnya secara
                            sukarela untuk maksud dan tujuan transfusi darah bagi orang lain
                            yang membutuhkan. semua orang dapat menjadi pendonor apabila
                            pendonor tersebut memenuhi persyaratan.
                            <br />
                        </p>

                    </div>
                    <div class="syarat">
                        <br />
                        <br />
                        <h3 id="sub-judul">2. Persyaratan Untuk Donor Darah</h3>
                        <hr style="
                    height: 3px;
                    color: black;
                    background-color: rgb(0, 0, 0);
                    " />
                        <ol id="list">
                            <li>Sehat jasmani dan rohani.</li>
                            <li>Usia 17 sampai dengan 60 tahun.</li>
                            <li>Tekanan darah: sistole 100 - 170+ dan diastole 70 - 100</li>
                            <li>Kadar haemoglobin 12,5g% s/d 17,0g%</li>
                            <li>Interval donor minimal 12 minggu atau 3 bulan sejak donor
                                darah sebelumnya (maksimal 5 kali dalam 2 tahun)</li>
                        </ol>

                    </div>
                    <div class="mengapa">
                        <br />
                        <br />
                        <h3 id="sub-judul">3. Mengapa kita perlu mendonorkan darah?</h3>
                        <hr style="
                    height: 3px;
                    color: black;
                    background-color: rgb(0, 0, 0);
                    " />

                        <ol id="list">
                            <li>
                                Kebutuhan yang besar : Setiap delapan detik, ada satu orang yang membutuhkan transfusi darah di Indonesia.
                            </li>
                            <li>
                                Pemeriksaan kesehatan gratis : Sebelum mendonorkan darah,
                                petugas akan memeriksa suhu tubuh, denyut nadi, tekanan darah
                                dan kadar hemoglobin Anda.
                            </li>
                            <li>
                                Tidak menyakitkan : Ya Anda memang akan merasa sakit. Namun,
                                rasa sakit itu tidak seberapa dan akan hilang dengan cepat.
                            </li>
                        </ol>
                    </div>
                </section>
                <div id="2"></div>
            </div>

            <br><br><br>

            <div class="container-manfaat">
                <section id="manfaat">
                    <h2 class="text-center text-white">Manfaat Donor Darah</h2>
                    <br><br>
                    <p class="text">
                        Cukup banyak manfaat dari donor darah, selain bermanfaat bagi diri kita, mendonorkan darah juga sangat amat bermanfaat bagi yang membutuhkannya. <br>
                        Berikut beberapa manfaat donor darah:
                        <br>
                        <b>Menyelamatkan Nyawa</b><br> Donor darah dapat menyelamatkan nyawa orang yang membutuhkan transfusi darah, seperti pasien yang mengalami kecelakaan, operasi besar, atau kondisi medis serius lainnya yang memerlukan darah tambahan.
                        <br>
                        <b>Meningkatkan Kesehatan Jantung</b><br> Donor darah dapat membantu mengurangi risiko penyakit jantung dengan mengurangi kadar zat besi dalam tubuh. Kadar zat besi yang tinggi dapat meningkatkan risiko penyakit jantung, dan donor darah membantu mengatur level zat besi.
                        <br>
                        <b>Stimulasi Produksi Sel Darah Baru</b><br> Donor darah mendorong tubuh untuk memproduksi sel darah baru sebagai respons terhadap kehilangan darah. Hal ini dapat membantu meningkatkan kesehatan sistem peredaran darah.
                        <br>
                        <b>Mengatur Berat Badan</b><br> Donor darah secara teratur dapat membantu mengatur berat badan karena tubuh membakar kalori untuk menggantikan volume darah yang hilang. Namun, penting untuk diingat bahwa donor darah tidak boleh dianggap sebagai cara utama untuk mengontrol berat badan.
                        <br>
                        <b>Deteksi Dini Penyakit</b><br> Sebelum seseorang menjadi donor darah, mereka harus melewati pemeriksaan kesehatan. Pemeriksaan ini dapat membantu mendeteksi dini beberapa kondisi kesehatan, seperti penyakit menular atau masalah hematologi, yang mungkin tidak terdeteksi tanpa pemeriksaan rutin.
                        <br>
                        <b>Meningkatkan Kesejahteraan Psikologis</b><br> Donor darah dapat memberikan kepuasan psikologis dan emosional karena memberikan kontribusi positif untuk membantu orang lain dalam waktu darurat atau ketika mereka membutuhkan bantuan medis.
                        <br>
                        <b>Memotivasi Untuk Hidup Sehat</b><br> Orang yang terlibat dalam kegiatan donor darah cenderung lebih sadar akan kesehatan mereka. Ini dapat memotivasi mereka untuk menjalani gaya hidup yang lebih sehat, termasuk pola makan yang baik, olahraga teratur, dan menghindari kebiasaan merokok atau mengonsumsi alkohol berlebihan.
                        <br>
                        <b>Mendukung Penelitian Medis</b><br> Darah yang didonasikan juga dapat digunakan untuk penelitian medis, membantu peneliti memahami penyakit, mengembangkan obat-obatan baru, dan meningkatkan pengobatan medis.
                        <br>
                        Penting untuk diingat bahwa donor darah harus memenuhi persyaratan kesehatan tertentu, dan proses donor darah harus dilakukan di fasilitas yang aman dan terkendali untuk memastikan keselamatan donor dan penerima darah.
                    </p>
                    <br><br>


                </section>
            </div>

            <br id="3"><br><br>

            <section id="alur">
                <h2 class="text-center">Alur Donor Darah</h2>
                <br><br>
                <h3 class="judul-alur">Hal yang perlu dipersiapkan sebelum donor</h3>
                <hr style="
                    height: 3px;
                    color: black;
                    background-color: rgb(0, 0, 0);"><br>
                <p class="">
                    Kita memerlukan tidur yang nyenyak di malam sebelum mendonor, sarapan pagi atau makan siang sebelum mendonor. Banyak minum seperti jus, susu sebelum mendonor. Rileks saat mendonor, dan banyak minum setelah mendonor. Kita bisa melanjutkan kegiatan setelah mendonor, asal hindari aktivitas fisik yang berat.
                </p>
                <p>Untuk lebih jelasnya anda dapat melihat alur dalam Animasi di bawah ini:</p>
                <br><br>
                <center>
                    <video width="700" height="400" controls>
                        <source src="{{ asset('user/assets/video/animasi.mp4') }}" type="video/mp4">
                </center>
            </section>
            <br id="4">
            <br>

            <section id="stok-darah">
                <h2 class="text-center">Stok Darah</h2>
                <div class="container">
<table class="table">
                    <thead class="bg-danger">
                        <tr>

                            <th class="text-white">Golongan Darah</th>
                            <th class="text-white">WB</th>
                            <th class="text-white">PRC</th>
                            <th class="text-white">TC</th>
                            <th class="text-white">FFP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                            <tr>
                                <td>{{ $item->gol_darah }}</td>
                                <td>{{ $item->wb }}</td>
                                <td>{{ $item->prc }}</td>
                                <td>{{ $item->tc }}</td>
                                <td>{{ $item->ffp }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </section>


            <section id="lokasi">
                <h2 class="text-center">Lokasi Donor Darah</h2>
                <br><br>

                <div class="gambar">
                    <label class="card" for="item-1" id="song-1">
                        <img src="{{ asset('user/assets/img/lokasi.jpg') }}">
                    </label>
                </div>

                <div class="maps">
                    <center>
                        <iframe class="rounded border-5" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126669.90127747119!2d107.81745806138979!3d-7.19117164082487!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68b0f8e3fe7e61%3A0x50bf97ee9ca0cd87!2sMarkas%20PMI%20Garut!5e0!3m2!1sen!2ssg!4v1705662870140!5m2!1sen!2ssg" width="800" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <br>
                        <h5>Untuk Mengetahui Lokasi PMI Terdekat</h5>
                        <a href="https://www.google.com/maps/search/pmi+terdekat/">
                            <button class="btn btn-primary">
                                KLIK DI SINI
                            </button>
                        </a>
                    </center>
                </div>
            </section>
            <br> <br id="5"> <br>

            <section id="kontak">
                <h2 class="text-center">Kontak PMI</h2>
                <div class="merah">
                    <div class="container text-white">

                        <h3>Unit Donor Darah PMI Kabupaten Garut</h3>
                        <h5>Alamat :Jl. Proklamasi No.3, Jayaraga, Kec. Tarogong Kidul, Kabupaten Garut, Jawa Barat 44151, Indonesia
                            <br>Telepon : 08262235118
                        </h5>

                    </div>
                </div>
            </section>




        </div>
    </main>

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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>