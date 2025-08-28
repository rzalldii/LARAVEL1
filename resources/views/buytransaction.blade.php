@extends('master')
@section('title')
Transaksi Beli
@endsection('title')
@section('content')
<script type="text/javascript">
    window.onload = function()
    {
        $("#nama_supplier").change(function(){
        var ambilid = $("#supplier-" + this.value).data('id_supplier');
        $("#id_supplier").val(ambilid);});
        $("#nama_customer").change(function(){
        var ambilid = $("#customer-" + this.value).data('id_customer');
        $("#id_customer").val(ambilid);});
    }
</script>
<div class="container">
    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <header class="section-header">
                <h3 class="section-title"> </h3>
            </header>
            <div class="form">
                @foreach($barang as $data)
                <form action="/formbuy" method="post">
                {{ csrf_field() }}
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" id="tanggal" data-rule="minlen:8"/>
                    </div>
                    <div class="form-group">
                        <label for="id_jual">ID Jual</label>
                        <input type="text" name="id_jual" class="form-control" id="id_jual"/>
                    </div>
                    <div class="form-group">
                        <label for="id_barang">ID Barang</label>
                        <input type="text" class="form-control" name="id_barang" id="id_barang" value="{{ $data->id_barang }}" data-rule="minlen:1" readonly/>
                    </div>
                    <div class="form-group">
                        <label for="id_supplier">ID Supplier</label>
                        <input type="text" class="form-control" name="id_supplier" id="id_supplier" data-rule="minlen:1" readonly/>
                    </div>
                    <div class="form-group">
                        <label for="id_customer">ID Customer</label>
                        <input type="text" class="form-control" name="id_customer" id="id_customer" data-rule="minlen:1" readonly/>
                    </div>
                    <div class="form-group">
                        <label for="jenis_barang">Jenis Barang</label>
                        <input type="text" class="form-control" name="jenis_barang" id="jenis_barang" value="{{ $data->jenis_barang }}" data-rule="minlen:1" readonly/>
                    </div>
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" id="nama_barang" value="{{ $data->nama_barang }}" data-rule="minlen:1" readonly/>
                    </div>
                    <div class="form-group">
                        <label for="nama_supplier">Nama Supplier</label>
                        <select name="nama_supplier" id="nama_supplier">
                            <option selected>Pilih Supplier</option>
                            @foreach($supplier as $sup)
                            <option value="{{ $sup->id_supplier }}" id="supplier-{{ $sup->id_supplier }}" data-id_supplier="{{ $sup->id_supplier }}">{{ $sup->nama_supplier }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nama_customer">Nama Customer</label>
                        <select name="nama_customer" id="nama_customer">
                            <option selected>Pilih Customer</option>
                            @foreach($customer as $cus)
                            <option value="{{ $cus->id_customer }}" id="customer-{{ $cus->id_customer }}" data-id_customer="{{ $cus->id_customer }}">{{ $cus->nama_customer }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="total_harga">Harga</label>
                        <input type="number" class="form-control" name="harga" id="harga" value="{{ $data->harga}}" data-rule="minlen:8" readonly required/>
                    </div>
                    <div class="form-group">
                        <label for="bayar_jual">Bayar</label>
                        <input type="number" class="form-control" name="bayar" id="bayar" onkeyup="totalharga();" data-rule="minlen:8"/>
                    </div>
                    <div class="form-group">
                        <label for="jumlah_bahan">Kembalian</label>
                        <input type="number" class="form-control" name="kembalian" id="kembalian" data-rule="minlen:8" readonly />
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">Beli</button>
                    </div>
                </form>
                @endforeach
            </div>
        </div>
    </div>
</div>
<script>
    function totalharga()
    {
        var harga = document.getElementById('harga').value;
        var bayar = document.getElementById('bayar').value;
        var kembalian = parseInt(bayar) - parseInt(harga);
        document.getElementById('kembalian').value = kembalian;
    }
</script>
@endsection('content')