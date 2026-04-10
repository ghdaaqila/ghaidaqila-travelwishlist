<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //query untuk menambah data
        DB::table('tb_product')->insert([
        [
            'nama_product'=>'Ebony&Ivory',
            'deskripsi'=>'this is a dummy description',
            'harga'=>999999999,
            'kategori_id'=>'1',
            'created_at'=>now()
        ],[
            'nama_product'=>'Yamato',
            'deskripsi'=>'this is a dummy description',
            'harga'=>909090909,
            'kategori_id'=>'1',
            'created_at'=>now()
        ],[
            'nama_product'=>'Gerbera',
            'deskripsi'=>'this is a dummy description',
            'harga'=>35000,
            'kategori_id'=>'1',
            'created_at'=>now()
        ]
        ]);
    }
}
