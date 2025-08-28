@extends('t_master')
@section('content')
<div class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="card">
            <div class="card-header">
            <h4 class="card-title"> Data Customer </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
				@foreach($customer as $data)
				<form action="/formeditcustomer" method="post">
				{{ csrf_field() }}
				<input type="hidden" name="id_customer" value="{{ $data->id_customer }}" class="form-control"> <br/>
				ID Customer <input type="text" required="required" name="id_customer" value="{{ $data->id_customer }}"readonly class="form-control"> <br/>
				Nama Customer <input type="text" required="required" name="nama_customer" value="{{ $data->nama_customer }}" class="form-control"> <br/>
				No Telp <input type="text" required="required" name="notelp" value="{{ $data->notelp }}" class="form-control"> <br/>
				Alamat <input type="text" required="required" name="alamat" value="{{ $data->alamat }}" class="form-control"> <br/>
				<input type="submit" value="Simpan" class="btn btn-primary">
                <input type="reset" value="Batal" class="btn btn-danger">
                <a class="btn btn-default" href="/viewcustomer">Kembali <i class="fas fa-chevron-left"></i></a>
				</form>
				@endforeach
        		</div>
			</div>
        </div>
    </div>
</div>
@endsection('content')