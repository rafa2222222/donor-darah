<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        session(['name' => $user->name]);
        session(['level' => $user->level]);
        session(['foto' => $user->foto]);
        return view('dashboard');
    }

    public function admin()
    {
        $user = Auth::user();
        session(['name' => $user->name]);
        session(['level' => $user->level]);
        session(['foto' => $user->foto]);
        return view('dashboard');
    }
}
