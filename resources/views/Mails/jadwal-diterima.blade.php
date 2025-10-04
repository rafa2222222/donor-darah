<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Jadwal Donor</title>
</head>
<body>
    <h2>Halo, {{ $pendaftar->nama }}</h2>
    <p>Selamat! Pendaftaran donor darah Anda telah diterima.</p>
    <p>Detail Jadwal:</p>
    <ul>
        <li>Tanggal: {{ $pendaftar->jadwal->tanggal ?? '-' }}</li>
        <li>Jam: {{ $pendaftar->jadwal->jam ?? '-' }}</li>
        <li>Golongan Darah: {{ $pendaftar->golongan_darah }}</li>
    </ul>
    <p>Mohon datang tepat waktu. Terima kasih sudah ikut serta dalam donor darah.</p>
</body>
</html>
