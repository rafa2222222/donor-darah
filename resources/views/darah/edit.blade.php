@extends('layouts.app')

@section('content')

<div class="row justify-content-center mb-5">
    <div class="col-lg-8">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-body">
                <h5 class="card-title pb-3">Edit Stok Darah</h5>
                <form action='{{ url('darah/'.$data->id) }}' method='post'>
                    @csrf
                    @method('PUT')
                    <div class="form-floating mb-3">
                        <input class="form-control" id="gol_darah" name="gol_darah" type="text" value="{{ $data->gol_darah }}" />
                        <label for="gol_darah">Golongan Darah</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="wb" name="wb" type="text" value="{{ $data->wb }}"/>
                        <label for="wb">WB</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="prc" name="prc" type="text" value="{{ $data->prc }}"/>
                        <label for="prc">PRC</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="tc" name="tc" type="text" value="{{ $data->tc }}"/>
                        <label for="tc">TC</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="ffp" name="ffp" type="text" value="{{ $data->ffp }}"/>
                        <label for="ffp">FFP</label>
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