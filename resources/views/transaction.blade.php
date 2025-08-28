@extends('t_master')
@section('content')
<div class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="card">
            <div class="card-header">
            <h4 class="card-title"> Data Transaksi </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                            <th>Nomor</th>
                            <th>ID Jual</th>
                            <th>ID Barang</th>
                            <th>ID Supplier</th>
                            <th>ID Customer</th>
                            <th>Jenis Barang</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Tanggal</th>
                            </tr>
                            <?php $no=1; ?>
		                    @foreach ($transaksi as $data)
		                    <tr>
			                <td>{{ $no++ }}</td>
			                <td>{{ $data->id_jual }}</td>
                            <td>{{ $data->id_barang }}</td>
                            <td>{{ $data->id_supplier }}</td>
                            <td>{{ $data->id_customer }}</td>
			                <td>{{ $data->jenis_barang }}</td>
			                <td>{{ $data->nama_barang }}</td>
                            <td>{{ $data->harga }}</td>
                            <td>{{ $data->tanggal }}</td>
		                    </tr>
		                    @endforeach
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection('content')