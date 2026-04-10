<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    //inisialisasi table produk
    protected $table = 'tb_product';

    //inisialisasi primary key di dalam table
    protected $primaryKey = 'id_product';

    //inisialisasi data yang dapat kita isi
   // protected $fillable = ['nama_produk','harga','stok'];
    //inisialisasi data yang tidak dapat kita isi
    protected $guarded = ['id_product'];
}
