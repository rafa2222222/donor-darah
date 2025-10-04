<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Darah;

class HalamananutamaController extends Controller
{
    public function index()
    {
        $data = Darah::orderBy('id', 'desc')->get();
        return view('index', compact('data'));
    }

    public function utama()
    {
        return view('utama');
    }

    public function home()
    {
        return view('eror');
    }
}
