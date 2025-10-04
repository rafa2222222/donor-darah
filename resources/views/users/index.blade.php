@extends('layouts.app')

@section('content')

<div class="card mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Tabel Data Users
        <p class="mt-3">
            <a href="{{ url('users/create') }}" type="button" class="btn btn-sm btn-primary">Tambah Users</a>
        </p>
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Level date</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Level</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </tfoot>
            <tbody>
                <?php $i = 1 ?>
                @foreach ($data as $item)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->level }}</td>
                    <td>
                        @if ($item->foto)
                        <img src="{{ url('foto').'/'.$item->foto }}" alt="" style="max-width: 100px; max-height: 100px">
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('users/'.$item->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('users/'.$item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini ?')" class="d-inline">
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