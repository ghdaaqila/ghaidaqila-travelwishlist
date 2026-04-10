@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10"> 
            <h1 class="mb-3">Let's see our creations</h1>
            <hr>
            
            <a href="/product/create" type="button" class="btn btn-primary mb-3">+ Add Creation</a>
            
            <div class="alert alert-primary">
                <b>Shop Name :</b> {{ $data_toko['nama_toko'] }} <br>
                <b>Address :</b> {{ $data_toko['alamat'] }} <br>
                <b>Shop Type :</b> {{ $data_toko['type'] }}
            </div>

            @if (session('message'))
                <div class="alert alert-primary">{{ session('message') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Creations List</span>
                    <div class="d-flex gap-2 align-items-center">
                        @if (Request()->keyword != '')
                            <a href="/product" class="btn btn-info">Reset</a>
                        @endif
                        <form class="input-group" style="width: 350px">
                            <input type="text" class="form-control" value="{{ Request()->keyword }}" name="keyword" placeholder="Search Product Data">
                            <button class="btn btn-success" type="submit">Search</button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Creation Name</th>
                                <th scope="col">Stock</th>
                                <th scope="col">Price</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data_product as $item)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $item->nama_product }}</td>
                                    <td>{{ $item->deskripsi }}</td> 
                                    <td>{{ $item->harga }}</td>
                                    <td>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus{{ $item->id_product }}">
                                            Hapus
                                        </button>
                                        <a href="/product/{{ $item->id_product }}/edit" class="btn btn-warning">Edit</a>
                                        <a href="/product/{{ $item->id_product }}" class="btn btn-info">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Data not found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Delete Confirmation Modals --}}
            @foreach ($data_product as $item)
                <div class="modal fade" id="hapus{{ $item->id_product }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="/product/{{ $item->id_product }}/" method="POST" class="modal-content">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Delete Data Confirmation</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Apakah anda yakin ingin menghapus data <b>{{ $item->nama_product }}</b>?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Gajadi</button>
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
