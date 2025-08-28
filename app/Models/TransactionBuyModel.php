<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionBuyModel extends Model
{
    use HasFactory;
    protected $table = "transaksi";

    protected $fillable = [
    'id_jual',
    'id_barang',
    'id_supplier',
    'id_customer',
    'jenis_barang',
    'nama_barang',
    'nama_supplier',
    'nama_customer',
    'harga',
    'tanggal'];
}