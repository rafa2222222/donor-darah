<?php

namespace App\Http\Controllers;

use App\Models\Darah;
use App\Models\Daftar;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class StokController extends Controller
{
    function stok()
    {
        $data = Darah::orderBy('id', 'desc')->get();
        return view('stok', compact('data'));
    }

    function daftar()
    {
        $data = Daftar::with('user')->orderBy('id', 'desc')->get();
        return view('daftar', compact('data'));
    }

    public function pengambilan()
    {
        $data = Jadwal::with(['daftar.user'])->orderBy('id', 'desc')->get();
        return view('jadwal', compact('data'));
    }
}
