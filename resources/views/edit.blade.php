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
				@foreach($barang as $data)
				<form action="/formedit" method="post">
				{{ csrf_field() }}
				<input type="hidden" name="id_barang" value="{{ $data->id_barang }}" class="form-control"> <br/>
				ID Barang <input type="text" required="required" name="id_barang" value="{{ $data->id_barang }}"readonly class="form-control"> <br/>
				Jenis Barang <input type="text" required="required" name="jenis_barang" value="{{ $data->jenis_barang }}" class="form-control"> <br/>
				Nama Barang <input type="text" required="required" name="nama_barang" value="{{ $data->nama_barang }}" class="form-control"> <br/>
				Harga <input type="text" required="required" name="harga" value="{{ $data->harga }}" class="form-control"> <br/>
				<input type="submit" value="Simpan" class="btn btn-primary">
                <input type="reset" value="Batal" class="btn btn-danger">
                <a class="btn btn-default" href="/view">Kembali <i class="fas fa-chevron-left"></i></a>
				</form>
				@endforeach
        		</div>
			</div>
        </div>
    </div>
</div>
@endsection('content')