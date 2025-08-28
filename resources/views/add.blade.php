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
		        <form action="/formadd" method="post">
                {{ csrf_field() }}
                ID Barang <input type="text" name="id_barang" required="required" class="form-control"> <br/>
                Jenis Barang <input type="text" name="jenis_barang" required="required" class="form-control"> <br/>
                Nama Barang <input type="text" name="nama_barang" required="required" class="form-control"> <br/>
		        Harga <input type="text" name="harga" required="required" class="form-control"> <br/>
                <input type="submit" value="Simpan" class="btn btn-primary">
                <input type="reset" value="Batal" class="btn btn-danger">
                <a class="btn btn-default" href="/view">Kembali <i class="fas fa-chevron-left"></i></a>
    	        </form>
                </div>
	        </div>
        </div>
    </div>
</div>
@endsection('content')