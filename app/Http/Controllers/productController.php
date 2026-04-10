<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;

class productController extends Controller
{
    public function index(Request $request){
        $toko = [
            'nama_toko'=>'Berried Delight',
            'alamat'=>'Redgrave City',
            'type'=>'Shop On Wheels'
        ];

        $search = $request->keyword;

       $product = product::when($search,function($query,$search){
        return $query->where('nama_product','like',"%{$search}%");
       })->get();
        return view('pages.product.show',[
            'data_toko'=>$toko,
            'data_product'=>$product
        ]);
    }

    public function create(){
        return view('pages.product.add');
    }

    public function store(Request $request){

        $request->validate ([
            'product_name'=>'required|min:4|max:12',
            'product_price'=>'required',
            'description'=>'required',
        ],[
            'product_name.min'=>'nama product minimal 4 huruf',
            'product_name.max'=>'nama product maximal 15 huruf',
            'product_name.required'=>'inputan nama product wajib diisi',
            'product_price.required'=>'inputan harga product harus diisi',
            'description.required'=>'inputan Deskripsi product harus diisi',
        ]);
        //DB::('tb_product')->create([]);
        product::create([
            'nama_product'=>$request->product_name,
            'harga'=>$request->product_price,
            'deskripsi'=>$request->description,
            'kategori_id'=>'1',
        ]);
        return redirect('/product')->with('message','Data succesfuly added');
    }
    
    public function show($id){
        $data = product::FindOrFail($id);
        return view('pages.product.detail',[
            'product'=>$data
        ]);
    }
    
    public function edit($id){
        $data = product::FindOrFail($id);
        return view('pages.product.edit',[
            'data'=>$data,
        ]);
    }

    public function update($id,Request $request){
       $request->validate ([
            'product_name'=>'required|min:4',
            'product_price'=>'required',
            'description'=>'required',
        ],[
            'product_name.min'=>'nama product minimal 4 huruf',
            'product_name.max'=>'nama product maximal 15 huruf',
            'product_name.required'=>'inputan nama product wajib diisi',
            'product_price.required'=>'inputan harga product harus diisi',
            'description.required'=>'inputan Deskripsi product harus diisi',
        ]);
        product::where('id_product',$id)->update([
            'nama_product'=>$request->product_name,
            'harga'=>$request->product_price,
            'deskripsi'=>$request->description,
        ]);

        return redirect('/product')->with('message','data edited');
    }

    public function destroy($id){
        product::FindOrFail($id)->delete();
        return redirect('/product')->with('message','Data Deleted');
    }
}