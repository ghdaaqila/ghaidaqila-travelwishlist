@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8"> 
            <div class="card">
                <div class="card-header">Edit Product's Data</div>
                <div class="card-body">
                    <form action="/product/{{$data->id_product}}" method="POST">
                        @method('PUT')
                        @csrf

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="product_name" class="form-control" value="{{$data->nama_product}}">
                                    @error('product_name')
                                    <div class="form-text text-danger">{{ $message }}</div>  
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">Price</label>
                                    <input type="number" name="product_price" class="form-control" value="{{$data->harga}}">
                                    @error('product_price')
                                    <div class="form-text text-danger">{{ $message }}</div>  
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-floating">
                                <textarea class="form-control" name="description" placeholder="Leave a comment here" style="height: 100px">{{$data->deskripsi}}</textarea>
                                <label>Product Description</label>
                            </div>
                            @error('description')
                            <div class="form-text text-danger">{{ $message }}</div>  
                            @enderror
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Update data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
