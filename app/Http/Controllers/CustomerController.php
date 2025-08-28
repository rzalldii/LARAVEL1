<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Redirect;
use View;

class CustomerController extends Controller
{
    public function viewdatacustomer()
    {
    	$data = DB::table('customer')->get();
    	return View::make('/viewcustomer')->with('customer', $data);
    }
    public function adddatacustomer()
    {
        return View('/addcustomer');
    }
    public function formaddcustomer()
    {
        $data = array(
            'id_customer' => Request()->get('id_customer'),
            'nama_customer' => Request()->get('nama_customer'),
            'notelp' => Request()->get('notelp'),
            'alamat' => Request()->get('alamat')
        );
        DB::table('customer')->insert($data);
        return Redirect::to('/viewcustomer');
    }
    public function editdatacustomer($id_customer)
    {
    	$data = DB::table('customer')->where('id_customer','=',$id_customer)->get();
    	return View('/editcustomer',['customer' => $data]);
    }
    public function formeditcustomer()
    {
    	$data = array(
            'id_customer' => Request()->get('id_customer'),
            'nama_customer' => Request()->get('nama_customer'),
            'notelp' => Request()->get('notelp'),
            'alamat' => Request()->get('alamat')
        );
        DB::table('customer')->where('id_customer','=',request()->get('id_customer'))->update($data);
        return Redirect::to('/viewcustomer');
    }
    public function deletedatacustomer($id_customer)
    {
    	DB::table('customer')->where('id_customer','=',$id_customer)->delete();
    	return Redirect::to('/viewcustomer');
    }
}
