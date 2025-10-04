@extends('layouts.app')

@section('content')

<div class="card mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Tabel Data Stok Darah
        <p class="mt-3">
            <a href="{{ url('darah/create') }}" type="button" class="btn btn-sm btn-primary">Tambah Stok Darah</a>
        </p>
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Golongan Darah</th>
                    <th>WB</th>
                    <th>PRC</th>
                    <th>TC</th>
                    <th>FFP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>No</th>
                    <th>Golongan Darah</th>
                    <th>WB</th>
                    <th>PRC</th>
                    <th>TC</th>
                    <th>FFP</th>
                    <th>Aksi</th>
                </tr>
            </tfoot>
            <tbody>
                <?php $i = 1 ?>
                @foreach ($data as $item)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->gol_darah }}</td>
                    <td>{{ $item->wb }}</td>
                    <td>{{ $item->prc }}</td>
                    <td>{{ $item->tc }}</td>
                    <td>{{ $item->ffp }}</td>
                    <td>
                        <a href="{{ url('darah/'.$item->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('darah/'.$item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini ?')" class="d-inline">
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