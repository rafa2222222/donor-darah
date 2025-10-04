<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;
    protected $table = 'jadwal';
    protected $fillable = ['tanggal', 'jam', 'id_daftar'];

    public $timestamps = false;

    public function daftar()
    {
        return $this->belongsTo(Daftardonor::class, 'id_daftar', 'id');
    }

}
