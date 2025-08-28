<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BuyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('index');
});

Route::get('/produk', function () {
    return view('produk');
});

Route::get('/login','App\Http\Controllers\CrudController@getlogin');

Route::post('/loginsuccess','App\Http\Controllers\CrudController@postlogin');

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/view','App\Http\Controllers\CrudController@viewdata');

Route::get('/add','App\Http\Controllers\CrudController@adddata');

Route::post('/formadd','App\Http\Controllers\CrudController@formadd');

Route::get('/edit/{id}','App\Http\Controllers\CrudController@editdata');

Route::post('/formedit','App\Http\Controllers\CrudController@formedit');

Route::get('/delete/{id}','App\Http\Controllers\CrudController@deletedata');

Route::get('/viewcustomer','App\Http\Controllers\CustomerController@viewdatacustomer');

Route::get('/addcustomer','App\Http\Controllers\CustomerController@adddatacustomer');

Route::post('/formaddcustomer','App\Http\Controllers\CustomerController@formaddcustomer');

Route::get('/editcustomer/{id}','App\Http\Controllers\CustomerController@editdatacustomer');

Route::post('/formeditcustomer','App\Http\Controllers\CustomerController@formeditcustomer');

Route::get('/deletecustomer/{id}','App\Http\Controllers\CustomerController@deletedatacustomer');

Route::get('/viewsupplier','App\Http\Controllers\SupplierController@viewdatasupplier');

Route::get('/addsupplier','App\Http\Controllers\SupplierController@adddatasupplier');

Route::post('/formaddsupplier','App\Http\Controllers\SupplierController@formaddsupplier');

Route::get('/editsupplier/{id}','App\Http\Controllers\SupplierController@editdatasupplier');

Route::post('/formeditsupplier','App\Http\Controllers\SupplierController@formeditsupplier');

Route::get('/deletesupplier/{id}','App\Http\Controllers\SupplierController@deletedatasupplier');

Route::get('/transaction','App\Http\Controllers\CrudController@viewtransaction');

Route::get('/buy','App\Http\Controllers\BuyController@viewdata');

Route::get('/buytransaction/{id}','App\Http\Controllers\BuyController@buytransaction');

Route::post('/formbuy','App\Http\Controllers\BuyController@formbuy');