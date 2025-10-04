@extends('layouts.app')

@section('content')

<div class="card mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Tabel Jadwal Pengambilan
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Tempat Tanggal lahir</th>
                    <th>Golongan Darah</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Tempat tanggal lahir</th>
                    <th>Golongan Darah</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>
            </tfoot>
            <tbody>
                <?php $i = 1 ?>
                @foreach ($data as $item)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->daftar->nama }}</td>
                    <td>{{ $item->daftar->ttl }}</td>
                    <td>{{ $item->daftar->golongan_darah }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->jam }}</td>
                    <td>
                        <a href="{{ url('jadwal/'.$item->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('jadwal/'.$item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini ?')" class="d-inline">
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