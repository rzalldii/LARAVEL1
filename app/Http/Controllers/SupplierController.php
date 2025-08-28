<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Redirect;
use View;

class SupplierController extends Controller
{
    public function viewdatasupplier()
    {
    	$data = DB::table('supplier')->get();
    	return View::make('/viewsupplier')->with('supplier', $data);
    }
    public function adddatasupplier()
    {
        return View('/addsupplier');
    }
    public function formaddsupplier()
    {
        $data = array(
            'id_supplier' => Request()->get('id_supplier'),
            'nama_supplier' => Request()->get('nama_supplier'),
            'notelp' => Request()->get('notelp'),
            'alamat' => Request()->get('alamat')
        );
        DB::table('supplier')->insert($data);
        return Redirect::to('/viewsupplier');
    }
    public function editdatasupplier($id_supplier)
    {
    	$data = DB::table('supplier')->where('id_supplier','=',$id_supplier)->get();
    	return View('/editsupplier',['supplier' => $data]);
    }
    public function formeditsupplier()
    {
    	$data = array(
            'id_supplier' => Request()->get('id_supplier'),
            'nama_supplier' => Request()->get('nama_supplier'),
            'notelp' => Request()->get('notelp'),
            'alamat' => Request()->get('alamat')
        );
        DB::table('supplier')->where('id_supplier','=',request()->get('id_supplier'))->update($data);
        return Redirect::to('/viewsupplier');
    }
    public function deletedatasupplier($id_supplier)
    {
    	DB::table('supplier')->where('id_supplier','=',$id_supplier)->delete();
    	return Redirect::to('/viewsupplier');
    }
}
