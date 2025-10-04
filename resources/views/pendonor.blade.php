@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card mt-5">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Tabel Data Pendonor
    </div>
    <div class="card-body" style="
display: block;
overflow-x: auto;
white-space: nowrap;
">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Tempat Tanggal lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Email</th>
                    <th>Nomor Telepon</th>
                    <th>Golongan Darah</th>
                    <th>BB</th>
                    <th>Riwayat Kesehatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1 ?>
                @foreach ($data as $item)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->ttl }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->noHp }}</td>
                    <td>{{ $item->golongan_darah }}</td>
                    <td>{{ $item->berat_badan }}</td>
                    <td>{{ $item->riwayat_kesehata }}</td>
                    <td class="d-flex align-items-center">
                        @if($item->status == 'tunggu')
                        <button class="btn btn-success btn-terima" data-id="{{ $item->id }}">terima</button>
                        <button class="btn btn-warning btn-tolak" data-id="{{ $item->id }}">tolak</button>
                        @endif
                        <form action="{{ url('donor/'.$item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini ?')" class="d-inline">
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

<!-- diterima modal -->
<div class="modal fade" id="terimaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Terima</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ Route('jadwal.store') }}" method="post">
            @csrf
            <input type="hidden" id="id-pendaftar" name="id_daftar">
            <div class="mb-3">
                <lable class="form-label">Jam</lable>
                <input type="time" class="form-control" name="jam">
            </div>
            <div class="mb-3">
                <lable class="form-label">tanggal</lable>
                <input type="date" class="form-control" name="tanggal">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
    </div>
  </div>
</div>

<!-- ditolak modal -->
<div class="modal fade" id="tolakModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Penolakan</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ Route('jadwal.tolak') }}" method="post">
            @csrf
            <input type="hidden" id="id-pendaftar-tolak" name="id_daftar">
            <div class="mb-3">
                <label for="" class="form-label">Alasan penolakan</label>
                <textarea name="alasan" id="" class="form-control"></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
    </div>
  </div>
</div>

<script>
    $(document).on('click', '.btn-terima', function() {
        let id = $(this).data('id')
        $('#id-pendaftar').val(id)

        $('#terimaModal').modal('show');
    })

     $(document).on('click', '.btn-tolak', function() {
        let id = $(this).data('id')
        $('#id-pendaftar-tolak').val(id)

        $('#tolakModal').modal('show');
    })
</script>
@endsection