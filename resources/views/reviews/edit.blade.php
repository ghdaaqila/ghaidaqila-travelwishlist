@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Review Edit') }}</div>
                <div class="card-body">
                    
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{route('reviews.index')}}" class="btn btn-primary btn-sm">Back</a>
                </div>
                <div class="card-body"></div>
                <div class="d-grip gap-2 d-md-flex juestify-content-md-end">
                    <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="md-2">
                            <label for="name" class="form-label">Nama tempat</label>
                            <select name="name" class="form-control @error('name') is-invalid @enderror">
                                <option>{{ old('name', $review->name) }}</option>
                                @foreach ($destination as $id=>$name)
                                <option value="{{ $name }}">{{$name}}</option>
                                    
                                @endforeach
                            </select>

                            <label for="rate" class="form-label">Rating</label>
                                <select name="rating" class="form-control @error('rating') is-invalid @enderror">
                                    <option value="">{{ old('rating', $review->rating) }}</option>
                                    <option value="⭐">⭐</option>
                                    <option value="⭐⭐">⭐⭐</option>
                                    <option value="⭐⭐⭐">⭐⭐⭐</option>
                                    <option value="⭐⭐⭐⭐">⭐⭐⭐⭐</option>
                                    <option value="⭐⭐⭐⭐⭐">⭐⭐⭐⭐⭐</option>
                                </select>
                            
                            <label for="review" class="form-label">Ulasan</label>
                            <input type="text" name="review" class="form-control @error('review') is-invalid @enderror" 
                            value={{ old('review', $review->review) }} placeholder="...">

                            <div class="md-2">
                            <label for="visit_date" class="form-label">Tanggal Berkunjung</label>
                            <input type="datetime-local" name="visit_date" id="visit_date"
                            class="form-control @error('visit_date') is-invalid @enderror" 
                            value="{{ $visit_date->format('Y-m-d\TH:i') }}">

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