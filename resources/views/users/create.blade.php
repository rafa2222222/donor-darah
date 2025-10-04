@extends('layouts.app')

@section('content')

<div class="row justify-content-center mb-5">
    <div class="col-lg-8">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-body">
                <h5 class="card-title pb-3">Tambah Data Users</h5>
                <form action='{{ url('users') }}' method='post' enctype="multipart/form-data">
                    @csrf
                    <div class="form-floating mb-3">
                        <input class="form-control" id="nik" name="nik" type="text" />
                        <label for="nik">NIK</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="name" name="name" type="text"/>
                        <label for="name">Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" name="email" type="email"/>
                        <label for="email">Email address</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="password" name="password" type="password"/>
                        <label for="password">Password</label>
                    </div>
                    <div class="mb-3">
                        <label for="level">Level</label>
                        <select class="form-control" id="level" value="{{ Session::get('level') }}" name="level">
                            <option>Pilih Level</option>
                            <option value = "user" {{ old('level') == "user" ? 'selected' : '' }}>User</option>
                            <option value= "admin" {{ old('level') == "admin" ? 'selected' : '' }}>admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="foto">Foto</label>
                        <input class="form-control" id="foto" name="foto" type="file" />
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