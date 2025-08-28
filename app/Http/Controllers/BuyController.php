<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupplierModel;
use App\Models\CustomerModel;
use App\Models\TransactionBuyModel;
use DB;
use Redirect;
use View;

class BuyController extends Controller
{
    public function viewdata()
    {
    	$data = DB::table('barang')->get();
    	return View::make('/buy')->with('barang', $data);
    }
    public function buytransaction($id_barang)
    {
        $data = DB::table('barang')->where('id_barang', $id_barang)->get();
        $supplier = SupplierModel::all();
        $customer = CustomerModel::all();
        return View('/buytransaction')
        ->with('barang',$data)
        ->with('supplier',$supplier)
        ->with('customer',$customer);
    }
    public function formbuy(Request $request)
    {
        $this->validate($request, [
            'id_jual' => 'required',
            'id_barang' => 'required',
            'id_supplier' => 'required',
            'id_customer' => 'required',
            'jenis_barang' => 'required',
            'nama_barang' => 'required',
            'nama_supplier' => 'required',
            'nama_customer' => 'required',
            'harga' => 'required',
            'tanggal' => 'required'
        ]);

        TransactionBuyModel::create([
            'id_jual' => $request->id_jual,
            'id_barang' => $request->id_barang,
            'id_supplier' => $request->id_supplier,
            'id_customer' => $request->id_customer,
            'jenis_barang' => $request->jenis_barang,
            'nama_barang' => $request->nama_barang,
            'nama_supplier' => $request->nama_supplier,
            'nama_customer' => $request->nama_customer,
            'harga' => $request->harga,
            'tanggal' => $request->tanggal
        ]);

        DB::table('transaksi')->get();
        return Redirect('/buy');
    }
}