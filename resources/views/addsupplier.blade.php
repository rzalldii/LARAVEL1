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
		        <form action="/formaddsupplier" method="post">
                {{ csrf_field() }}
                ID Supplier <input type="text" name="id_supplier" required="required" class="form-control"> <br/>
                Nama Supplier <input type="text" name="nama_supplier" required="required" class="form-control"> <br/>
                No Telp <input type="text" name="notelp" required="required" class="form-control"> <br/>
		        Alamat <input type="text" name="alamat" required="required" class="form-control"> <br/>
                <input type="submit" value="Simpan" class="btn btn-primary">
                <input type="reset" value="Batal" class="btn btn-danger">
                <a class="btn btn-default" href="/viewsupplier">Kembali <i class="fas fa-chevron-left"></i></a>
    	        </form>
                </div>
	        </div>
        </div>
    </div>
</div>
@endsection('content')