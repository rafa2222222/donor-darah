<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendonor;
use App\Models\Daftardonor;
use Hash;

class pendonorcontroller extends Controller
{
    function index()
    {
        $data = Daftardonor::all();
        return view('users.pendonor', compact('data'));
    }
    public function create()
    {
        return view('users.tambahPendonor');
    }
    public function store(Request $request)
    {

        $data = $request->validate(
            [
                'lokasi_donor' => 'required',
                'tanggal_donor' => 'required',
                'nama_pendonor' => 'required',
                'kelamin' => 'required',
                'telepon' => 'required',
                'email' => 'required',
                'tanggal_lahir' => 'required',
                'tempat_lahir' => 'required',
                'alamat' => 'required',
                'kelurahan' => 'required',
                'kecamatan' => 'required',
                'RT' => 'required',
                'RW' => 'required',
                'pekerjaan' => 'required',
                'donor_keberapa' => 'required',
                'tanggal_terakhir_donor' => 'required',
                'dimana' => 'required',
            ]
        );

        $data = [
            'lokasi_donor' => $request->lokasi_donor,
            'tanggal_donor' => $request->tanggal_donor,
            'nama_pendonor' => $request->nama_pendonor,
            'kelamin' => $request->kelamin,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'alamat' => $request->alamat,
            'kelurahan' => $request->kelurahan,
            'kecamatan' => $request->kecamatan,
            'RT' => $request->RT,
            'RW' => $request->RW,
            'pekerjaan' => $request->pekerjaan,
            'donor_keberapa' => $request->donor_keberapa,
            'tanggal_terakhir_donor' => $request->tanggal_terakhir_donor,
            'dimana' => $request->dimana,
        ];
        Pendonor::create($data);
        return redirect('utama')->with('success', 'Data Telah Ditambahkan');
    }
    public function show(){
        $data = Daftardonor::all();
        return view('pendonor', compact('data'));
    }
    public function destroy($id)
    {
        Pendonor::where('id', $id)->delete();
        return redirect()->route('show')->with('success','Data Berhasil Dihapus');
    }
}
