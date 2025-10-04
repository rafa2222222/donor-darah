<?php

namespace App\Http\Controllers;

use App\Models\Darah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DarahController extends Controller
{
    public function index()
    {
        $data = Darah::orderBy('id', 'desc')->get();
        return view('darah.index', compact('data'));
    }

    public function create()
    {
        return view('darah.create');
    }

    public function store(Request $request)
    {
        Session::flash('gol_darah', $request->gol_darah);
        Session::flash('wb', $request->wb);
        Session::flash('prc', $request->prc);
        Session::flash('tc', $request->tc);
        Session::flash('ffp', $request->ffp);

        $request->validate(
            [
                'gol_darah' => 'required',
                'wb' => 'required',
                'prc' => 'required',
                'tc' => 'required',
                'ffp' => 'required',
            ],
            [
                'gol_darah.required' => 'Golongan Darah Wajib Diisi',
                'wb.required' => 'WB Wajib Diisi',
                'prc.required' => 'PRC Wajib Diisi',
                'tc.required' => 'TC Wajib Diisi',
                'ffp.required' => 'FFP Wajib Diisi',
            ]);

            $data = [
                'gol_darah' => $request->gol_darah,
                'wb' => $request->wb,
                'prc' => $request->prc,
                'tc' => $request->tc,
                'ffp'=> $request->ffp,
            ];
            Darah::create($data);

            if ($data){
                return redirect('darah')->with('success', 'Stok Telah Ditambahkan');
            }else{
                return redirect('darah/store')->with('Stok Gagal Ditambahkan');
            }
    }

    public function edit($id)
    {
        $data = Darah::where('id', $id)->first();
        return view('darah.edit')->with('data', $data);
    }

    public function update(Request $request, $id)
    {
        Session::flash('gol_darah', $request->gol_darah);
        Session::flash('wb', $request->wb);
        Session::flash('prc', $request->prc);
        Session::flash('tc', $request->tc);
        Session::flash('ffp', $request->ffp);

        $request->validate(
            [
                'gol_darah' => 'required',
                'wb' => 'required',
                'prc' => 'required',
                'tc' => 'required',
                'ffp' => 'required',
            ],
            [
                'gol_darah.required' => 'Golongan Darah Wajib Diisi',
                'wb.required' => 'WB Wajib Diisi',
                'prc.required' => 'PRC Wajib Diisi',
                'tc.required' => 'TC Wajib Diisi',
                'ffp.required' => 'FFP Wajib Diisi',
            ]);

            $data = [
                'gol_darah' => $request->gol_darah,
                'wb' => $request->wb,
                'prc' => $request->prc,
                'tc' => $request->tc,
                'ffp'=> $request->ffp,
            ];

            Darah::where('id',$id)->update($data);
            return redirect()->to('darah')->with('success', 'Data Berhasil Di Update');
    }

    public function destroy($id)
    {
        Darah::where('id', $id)->delete();
        return redirect()->to('darah')->with('success','Data Berhasil Dihapus');
    }

}
