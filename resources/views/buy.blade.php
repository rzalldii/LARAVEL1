@extends('master')
@section('title')
Beli
@endsection('title')
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-primary">
                    <h4 class="card-title "> </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table width="100%" class="table table-hover" id="dataTables-example">
                                <thead>
                                <tr>
                                <th>Nomor</th>
                                <th>Jenis Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th> </th>
                                </tr>
                                <?php $no=1; ?>
		                        @foreach ($barang as $data)
		                        <tr>
			                    <td>{{ $no++ }}</td>
			                    <td>{{ $data->jenis_barang }}</td>
			                    <td>{{ $data->nama_barang }}</td>
                                <td>{{ $data->harga }}</td>
			                    <td><a class="btn btn-primary" href="buytransaction/{{ $data -> id_barang }}">Beli <i class="fas fa-shopping-cart"></i></a></td>
		                        </tr>
		                        @endforeach
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection('content')