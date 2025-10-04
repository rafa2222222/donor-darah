<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DaftarController extends Controller
{
    public function index()
    {
        $data = Daftar::with('user')->orderBy('id', 'desc')->get();
        return view('daftar.index', compact('data'));
    }

    public function store(Request $request)
    {
        Session::flash('gol_darah', $request->gol_darah);
        Session::flash('jenis_darah', $request->jenis_darah);

        $request->validate(
            [
                'gol_darah' => 'required',
                'jenis_darah' => 'required',
            ],
            [
                'gol_darah.required' => 'Golongan Darah Wajib Diisi',
                'jenis_darah.required' => 'Jenis Darah Wajib Diisi',
            ]);

            $id_user = Auth::id();

            $data = [
                'id_user' => $id_user,
                'gol_darah' => $request->gol_darah,
                'jenis_darah' => $request->jenis_darah,
            ];
            Daftar::create($data);

            if ($data){
                return redirect('daftar')->with('success', 'Stok Telah Ditambahkan');
            }else{
                return redirect('')->with('Stok Gagal Ditambahkan');
            }
    }

    public function destroy($id)
    {
        Daftar::where('id', $id)->delete();
        return redirect()->to('pendaftar')->with('success','Data Berhasil Dihapus');
    }
}
