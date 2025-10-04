<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Daftardonor;

class DaftarDonorController extends Controller
{
    public function index() {
        return view('form-daftar');
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string',
            'ttl' => 'required|string|max:255',
            'email' => 'required|unique:daftar_donor',
            'alamat' => 'required|string',
            'noHp' => 'required',
            'golongan_darah' => 'required|string',
            'berat_badan' => 'required|numeric',
            'riwayat_kesehata' => 'nullable|string',
            'pernyataan' => 'accepted',
        ]);

        $validatedData['pernyataan'] = $request->has('pernyataan') ? 1 : 0;
        $validatedData['status'] = 'tunggu';

        Daftardonor::create($validatedData);

        return redirect()->back()->with('success', 'Pendaftaran donor berhasil disimpan.');
    }
}
