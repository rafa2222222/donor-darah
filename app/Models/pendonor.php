<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pendonor extends Model
{
    use HasFactory;
    protected $table = 'pendonor';
    protected $fillable = ['lokasi_donor', 'tanggal_donor', 'nama_pendonor', 'kelamin', 'telepon', 'email', 'tanggal_lahir', 'tempat_lahir', 'alamat', 'kelurahan', 'kecamatan', 'RT', 'RW', 'pekerjaan', 'donor_keberapa', 'tanggal_terakhir_donor', 'dimana',];
}
