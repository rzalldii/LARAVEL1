@extends('t_master')
@section('content')
<div class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="card">
            <div class="card-header">
            <h4 class="card-title"> Data Barang </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                            <th>Nomor</th>
                            <th>ID Barang</th>
                            <th>Jenis Barang</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                            </tr>
                            <?php $no=1; ?>
		                    @foreach ($barang as $data)
		                    <tr>
			                <td>{{ $no++ }}</td>
			                <td>{{ $data->id_barang }}</td>
			                <td>{{ $data->jenis_barang }}</td>
			                <td>{{ $data->nama_barang }}</td>
                            <td>{{ $data->harga }}</td>
			                <td><a class="btn btn-warning" href="/edit/{{ $data->id_barang }}"><i class="fas fa-edit"></i></a> <a class="btn btn-danger" href="/delete/{{ $data->id_barang }}"><i class="fas fa-trash-alt"></i></a></td>
		                    </tr>
		                    @endforeach
                        </thead>
                    </table>
                    <a class="btn btn-primary" href="/add">Tambah Data <i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection('content')