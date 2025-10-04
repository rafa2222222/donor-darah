<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daftardonor extends Model
{
    use HasFactory;
    protected $table = 'daftar_donor';
    protected $guarded = [];

     public function jadwal()
    {
        return $this->hasOne(Jadwal::class, 'id_daftar', 'id');
    }
}
