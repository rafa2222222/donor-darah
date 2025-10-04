<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    function index()
    {
        return view('login');
    }

    function login(Request $request)
    {
        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ],[
            'email.required'=>'Email Wajib Diisi',
            'password.required'=>'Password Wajib Diisi'
        ]);

        $infologin = [
            'email'=>$request->email,
            'password'=>$request->password,
        ];

        if(Auth::attempt($infologin)){
            if(Auth::user()->level == 'user'){
                return redirect('/utama')->with('success','Anda Berhasil Login');
            }elseif(Auth::user()->level == 'admin'){
                return redirect('dashboard')->with('success','Anda Berhasil Login');
            }
        }else{
            return redirect('/login')->withErrors('Username dan Password Yang Dimasukan Tidak Sesuai')->withInput();
        }
    }

    function logout()
    {
        Auth::logout();
        return redirect('/')->with('success','Anda Berhasil Logout');
    }

    function indexregister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        Session::flash('name', $request->name);
        Session::flash('email', $request->email);
        Session::flash('password', $request->password);

        $request->validate(
            [
                'nik'=>'required|unique:users,nik',
                'name' => 'required',
                'email' => 'required|email|unique:users',
                'password' => 'required',
                'foto'=>'mimes:jpeg,jpg,png,gif|max:2048',
            ],
            [
                'nik.unique'=>'NIK Yang Diisikan Sudan Ada Pada Database',
                'name.required' => 'Nama Wajib Diisi',
                'email.required' => 'Email Wajib Diisi',
                'email.email' => 'Silahkan Masukan Email Yang Valid',
                'email.unique' => 'Email Sudah Ada, Silahkan Input Email Lain',
                'password.required' => 'Password Wajib Diisi',
                'foto.mimes'=>'Extension Foto Yang Diperbolehkan Hanya jpeg, jpg, png dan gif',
                'foto.max' => 'Foto Lebih Dari 2 MB',
            ]);

            $foto_file = $request->file('foto');
            $foto_ekstensi = $foto_file->extension();
            $foto_nama = date('ymdhis'). ".".$foto_ekstensi;
            $foto_file->move(public_path('foto'),$foto_nama);

            $data = [
                'nik' => $request->nik,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'foto'=>$foto_nama,
            ];
            User::create($data);

            if ($data){
                return redirect('login')->with('success', 'Users Telah Ditambahkan');
            }else{
                return redirect('register')->with('error', 'Users Gagal Ditambahkan');
            }
    }
    
}
