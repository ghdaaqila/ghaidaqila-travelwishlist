@extends('layouts.master')

@section('content')
 <div class="card">
    <div class="card-header">add product data</div>
    <div class="card-body">
    <form action="/product" method="POST">
      @csrf
     <div class="row">
        <div class="col-sm-6">
        <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="product_name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        @error('product_name')
        <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>  
        @enderror
        </div>
     </div>
     <div class="row">
        <div class="col-sm-6">
        <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="product_price" class="form-control">
         @error('product_price')
        <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>  
        @enderror
        </div>
     </div>
     <div class="com-12">
      <div class="form-floating">
         <textarea class="form-control" name="description" placeholder="Leave a comment here" style="height: 100px"></textarea>
         <label>Product Description</label>
      </div>
       @error('description')
        <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>  
        @enderror
     </div>
     <div class="col-sm-12 mt-3">
         <button type="submit" class="btn btn-primary">add data</button>
     </div>
     </div>
    </div>
 </div>
@endsection