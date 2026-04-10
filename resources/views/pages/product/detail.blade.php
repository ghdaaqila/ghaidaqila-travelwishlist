@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-3">Product Detail</h1>
            <hr>
            
            <div class="card">
                <div class="card-header">
                    Detail
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="https://i.pinimg.com/736x/c4/15/62/c415621244bb7d1efc181a6971963b15.jpg" 
                             class="img-fluid rounded shadow-sm" alt="Product Image" style="max-height: 300px;">
                    </div>

                    <p><b>Product Name:</b> {{ $product->nama_product }}</p>
                    <p><b>Description:</b> {{ $product->deskripsi }}</p>
                    <p><b>Price:</b> Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    <p><b>Category:</b> Tool</p>
                    <p><b>Stock:</b> 100</p>

                    <a href="/product" type="button" class="btn btn-primary mt-3">Back to Product Page</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
