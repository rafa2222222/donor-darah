<?php

namespace App\Http\Controllers;

use App\Models\Daftardonor;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Mail\JadwalDiterimaMail;
use App\Mail\JadwalDitolakMail;
use App\Mail\JadwalUpdateMail;
use Illuminate\Support\Facades\Mail;

class JadwalController extends Controller
{
    public function index()
    {
        $data = Jadwal::with(['daftar'])->orderBy('id', 'desc')->get();
        return view('jadwal.index', compact('data'));
    }

    public function store(Request $request)
    {

        $request->validate(
            [   
                'tanggal' => 'required',
                'jam' => 'required',
                'id_daftar' => 'required',
            ],
            [
                'tanggal.required' => 'Tanggal Wajib Diisi',
                'jam.required' => 'Jam Wajib Diisi',
                'id_daftar.required' => 'ID Pengambilan Wajib Diisi',
            ]);

            $data = [
                'tanggal' => $request->tanggal,
                'jam' => $request->jam,
                'id_daftar' => $request->id_daftar,
            ];
            Jadwal::create($data);

            $pendaftar = Daftardonor::where('id', $request->id_daftar)->first();
            $pendaftar->status = 'diterima';
            $pendaftar->update();

            if ($pendaftar && $pendaftar->email) {
                Mail::to($pendaftar->email)->send(new JadwalDiterimaMail($pendaftar));
            }


            if ($data){
                return redirect('jadwal')->with('success', 'Jadwal Telah Ditambahkan');
            }else{
                return redirect('jadwal/store')->with('Jadwal Gagal Ditambahkan');
            }
    }

    public function tolak(Request $request) {
         $pendaftar = Daftardonor::where('id', $request->id_daftar)->first();
         $alasan = $request->alasan;
          // Update status jika perlu
        $pendaftar->status = 'ditolak';
        $pendaftar->update();

        // Kirim email penolakan
        if ($pendaftar && $pendaftar->email) {
            Mail::to($pendaftar->email)->send(new JadwalDitolakMail($pendaftar, $alasan));
        }

    return redirect()->back()->with('success', 'Pendaftar telah ditolak dan email sudah dikirim.');
    }

    public function edit($id)
    {
        // Ambil data Jadwal berdasarkan ID
        $data = Jadwal::findOrFail($id);

        // Ambil data Daftar untuk dropdown
        $daftar = Daftardonor::all();

        return view('jadwal.edit', compact('data', 'daftar'));
    }

    public function update(Request $request, $id)
    {
        // Validasi form dan proses pembaruan data
        $request->validate([
            'tanggal' => 'required',
            'jam' => 'required',
        ]);

        $jadwal = Jadwal::findOrFail($id);
        $jadwal->tanggal = $request->tanggal;
        $jadwal->jam = $request->jam;
        $jadwal->save();

        if ($jadwal->daftar && $jadwal->daftar->email) {
            Mail::to($jadwal->daftar->email)->send(new JadwalUpdateMail($jadwal));
        }

        return redirect()->to('jadwal')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Jadwal::where('id', $id)->delete();
        return redirect()->to('jadwal')->with('success','Data Berhasil Dihapus');
    }
    
}
