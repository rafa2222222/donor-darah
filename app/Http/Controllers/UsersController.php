<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UsersController extends Controller
{
    public function index()
    {
        $data = User::orderBy('id', 'desc')->get();
        return view('users.index', compact('data'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        Session::flash('nik', $request->nik);
        Session::flash('name', $request->name);
        Session::flash('email', $request->email);
        Session::flash('password', $request->password);
        Session::flash('level', $request->level);

        $request->validate(
            [
                'nik'=>'required|unique:users,nik',
                'name' => 'required',
                'email' => 'required|email|unique:users',
                'password' => 'required',
                'level' => 'required',
                'foto'=>'required|mimes:jpeg,jpg,png,gif|max:2048',
            ],
            [
                'nik.unique'=>'NIK Yang Diisikan Sudan Ada Pada Database',
                'name.required' => 'Nama Wajib Diisi',
                'email.required' => 'Email Wajib Diisi',
                'email.email' => 'Silahkan Masukan Email Yang Valid',
                'email.unique' => 'Email Sudah Ada, Silahkan Input Email Lain',
                'password.required' => 'Password Wajib Diisi',
                'level.required' => 'Level Wajib Diisi',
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
                'level'=> $request->level,
                'foto'=>$foto_nama,
            ];
            User::create($data);

            if ($data){
                return redirect('users')->with('success', 'Users Telah Ditambahkan');
            }else{
                return redirect('users/store')->with('Users Gagal Ditambahkan');
            }
    }

    public function edit($id)
    {
        $data = User::where('id', $id)->first();
        return view('users.edit')->with('data', $data);
    }

    public function update(Request $request, $id)
    {
        Session::flash('name', $request->name);
        Session::flash('email', $request->email);
        Session::flash('password', $request->password);
        Session::flash('level', $request->level);

        $request->validate(
            [
                'name' => 'required',
                'email' => 'required|email',
                'password' => 'required',
                'level' => 'required',
            ],
            [
                'name.required' => 'Nama Wajib Diisi',
                'email.required' => 'Email Wajib Diisi',
                'email.email' => 'Silahkan Masukan Email Yang Valid',
                'password.required' => 'Password Wajib Diisi',
                'level.required' => 'Level Wajib Diisi',
            ]);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'level'=> $request->level,
            ];

            if($request->hasFile('foto')) {
                $request->validate([
                    'foto' => 'mimes:jpeg,jpg,png,gif|max:2048'
                ],[
                    'foto.mimes'=>'Extension Foto Yang Diperbolehkan Hanya jpeg, jpg, png dan gif',
                    'foto.max' => 'Foto Lebih Dari 2 MB',
                ]);
                $foto_file = $request->file('foto');
                $foto_ekstensi = $foto_file->extension();
                $foto_nama = date('ymdhis'). ".".$foto_ekstensi;
                $foto_file->move(public_path('foto'),$foto_nama);
    
                $data_foto = User::where('id',$id)->first();
                File::delete(public_path('foto').'/'.$data_foto->foto);
    
                $data['foto'] = $foto_nama;
            }

            User::where('id',$id)->update($data);
            return redirect()->to('users')->with('success', 'Data Berhasil Di Update');
    }

    public function destroy($id)
    {
        $data = User::where('id',$id)->first();
        File::delete(public_path('foto').'/'.$data->foto);

        User::where('id', $id)->delete();
        return redirect()->to('users')->with('success','Data Berhasil Dihapus');
    }
}
