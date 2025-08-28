<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Redirect;
use View;

class CrudController extends Controller
{
    public function getlogin()
    {
        return View('/login');
    }
    public function postlogin(Request $request)
    {
        return View('/dashboard');
    }
    public function viewdata()
    {
    	$data = DB::table('barang')->get();
    	return View::make('/view')->with('barang', $data);
    }
    public function adddata()
    {
        return View('/add');
    }
    public function formadd()
    {
        $data = array(
            'id_barang' => Request()->get('id_barang'),
            'jenis_barang' => Request()->get('jenis_barang'),
            'nama_barang' => Request()->get('nama_barang'),
            'harga' => Request()->get('harga')
        );
        DB::table('barang')->insert($data);
        return Redirect::to('/view');
    }
    public function editdata($id_barang)
    {
    	$data = DB::table('barang')->where('id_barang','=',$id_barang)->get();
    	return View('/edit',['barang' => $data]);
    }
    public function formedit()
    {
    	$data = array(
            'id_barang' => Request()->get('id_barang'),
            'jenis_barang' => Request()->get('jenis_barang'),
            'nama_barang' => Request()->get('nama_barang'),
            'harga' => Request()->get('harga')
        );
        DB::table('barang')->where('id_barang','=',request()->get('id_barang'))->update($data);
        return Redirect::to('/view');
    }
    public function deletedata($id_barang)
    {
    	DB::table('barang')->where('id_barang','=',$id_barang)->delete();
    	return Redirect::to('/view');
    }
    public function viewtransaction()
    {
    	$data = DB::table('transaksi')->get();
    	return View::make('/transaction')->with('transaksi', $data);
    }
}