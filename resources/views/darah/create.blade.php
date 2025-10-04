@extends('layouts.app')

@section('content')

<div class="row justify-content-center mb-5">
    <div class="col-lg-8">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-body">
                <h5 class="card-title pb-3">Tambah Stok Darah</h5>
                <form action='{{ url('darah') }}' method='post'>
                    @csrf
                    <div class="form-floating mb-3">
                        <input class="form-control" id="gol_darah" name="gol_darah" type="text" />
                        <label for="gol_darah">Golongan Darah</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="wb" name="wb" type="text"/>
                        <label for="wb">WB</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="prc" name="prc" type="text"/>
                        <label for="prc">PRC</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="tc" name="tc" type="text"/>
                        <label for="tc">TC</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="ffp" name="ffp" type="text"/>
                        <label for="ffp">FFP</label>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                        <button class="btn btn-primary" type="submit" name="submit">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection