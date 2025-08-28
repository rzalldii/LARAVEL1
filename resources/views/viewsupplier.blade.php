@extends('t_master')
@section('content')
<div class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="card">
            <div class="card-header">
            <h4 class="card-title"> Data Supplier </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                            <th>Nomor</th>
                            <th>ID Supplier</th>
                            <th>Nama Supplier</th>
                            <th>No Telp</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                            </tr>
                            <?php $no=1; ?>
		                    @foreach ($supplier as $data)
		                    <tr>
			                <td>{{ $no++ }}</td>
			                <td>{{ $data->id_supplier }}</td>
			                <td>{{ $data->nama_supplier }}</td>
			                <td>{{ $data->notelp }}</td>
                            <td>{{ $data->alamat }}</td>
			                <td><a class="btn btn-warning" href="/editsupplier/{{ $data->id_supplier }}"><i class="fas fa-edit"></i></a> <a class="btn btn-danger" href="/deletesupplier/{{ $data->id_supplier }}"><i class="fas fa-trash-alt"></i></a></td>
		                    </tr>
		                    @endforeach
                        </thead>
                    </table>
                    <a class="btn btn-primary" href="/addsupplier">Tambah Data <i class="fas fa-plus"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection('content')