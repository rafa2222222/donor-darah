@extends('layouts.app')

@section('content')

<div class="row justify-content-center mb-5">
    <div class="col-lg-8">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-body">
                <h5 class="card-title pb-3">Edit Jadwal</h5>
                <form action='{{ url('jadwal/'.$data->id) }}' method='post'>
                    @csrf
                    @method('PUT')
                    <div class="form-floating mb-3">
                        <input class="form-control" id="id_daftar" name="id_daftar" type="text" value="{{ $data->id_daftar }}" disabled/>
                        <label for="id_daftar">Id Pengambilan</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="tanggal" name="tanggal" type="date" value="{{ $data->tanggal }}" />
                        <label for="tanggal">Tanggal Pengambilan</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="jam" name="jam" type="time" value="{{ $data->jam }}"/>
                        <label for="jam">Jam Pengambilan</label>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <button class="btn btn-primary" type="submit" name="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection