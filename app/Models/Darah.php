<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Darah extends Model
{
    use HasFactory;
    protected $table = 'darah';
    protected $fillable = ['gol_darah','wb','prc','tc','ffp'];

    public $timestamps = false;
}
