@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('edit') }}</div>
                <div class="card-body">
                    
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{route('destinations.index')}}" class="btn btn-primary btn-sm">Back</a>
                </div>
                <div class="card-body"></div>
                <div class="d-grip gap-2 d-md-flex juestify-content-md-end">
                    <form action="{{ route('destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="md-3">
                             {{-- Show current cover --}}
                        <div class="mb-3">
                            <label class="form-label">Current Cover</label><br>
                            @if($destination->image && file_exists(public_path($destination->image)))
                                <img src="{{ asset($destination->image) }}" alt="image" width="100" style="object-fit: image;">
                            @else
                                <img src="{{ asset('images/default.png') }}" alt="default image" width="100" style="object-fit: image;">
                            @endif
                        </div>

                        {{-- Upload new cover --}}
                        <div class="mb-3">
                            <label for="image" class="form-label">Change Image</label>
                            <input type="file" name="image" id="image" accept="image/*" class="form-control">
                        </div>
                            <label for="name" class="form-label">Nama Tempat</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            id="name" value={{ old('name', $destination->name) }} placeholder="where do you wanna go?...">

                            <label for="inputCategory" class="form-label">Category</label>
                            <select name="category" class="form-control @error('category') is-invalid @enderror">
                                <option> {{ old('category', $destination->category) }}</option>
                                @foreach ($category as $id=>$category)
                                <option value="{{ $category }}">{{$category}}</option>
                                    
                                @endforeach
                            </select>
                            
                            <label for="inputDescription" class="form-label">Description</label>
                            <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
                            id="inputDescription" value={{ old('description', $destination->description) }} placeholder="...">

                            <label for="inputLocation" class="form-label">Lokasi</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                            id="inputLocation" value={{ old('location', $destination->location) }} placeholder="...">


                            <label for="status" class="form-label">Status</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="">{{ old('status', $destination->status) }}</option>
                                    <option value="wishlist">Wishlist</option>
                                    <option value="visited">Visited</option>
                                </select>

                            <label for="inputBudget" class="form-label">Budget</label>
                            <input type="number" name="estimated_budget" class="form-control @error('budget') is-invalid
                            @enderror" id="inputBudget"  value={{ old('estimated_budget', $destination->estimated_budget) }} placeholder="insert budget...">

                             {{-- @error('book')
                             <div class="form-text text-danger">{{ $message }}</div> 
                             @enderror --}}
                             <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
                 </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection