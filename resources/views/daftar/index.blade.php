@extends('layouts.app')

@section('content')

<div class="card mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Tabel Data Pendaftar
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Id Pengambilan</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Golongan Darah</th>
                    <th>Jensi Darah</th> 
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No</th>
                    <th>Id Pengambilan</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Golongan Darah</th>
                    <th>Jensi Darah</th> 
                    <th>Aksi</th>
                </tr>
            </tfoot>
            <tbody>
                <?php $i = 1 ?>
                @foreach ($data as $item)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->user->nik }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->gol_darah }}</td>
                    <td>{{ $item->jenis_darah }}</td>
                    <td>
                        <form action="{{ url('pendaftar/'.$item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini ?')" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" name="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection