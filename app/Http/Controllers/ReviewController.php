<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Destination;
use App\Http\Requests\ReviewStoreRequest;
use App\Http\Requests\ReviewUpdateRequest;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reviews     = Review::latest()->paginate(15);
        $destination = Destination::pluck('name', 'id');
        $visit_date  = Carbon::now('Asia/Jakarta');

        return view('reviews.index', compact('reviews', 'destination', 'visit_date'))
            ->with('i', (request()->input('page', 1) - 2) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewStoreRequest $request)
    {
        $data = $request->validated();

        // Handle image uploads
        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('reviews', 'public');
            }
        }

        Review::create($data);

        return redirect()->route('reviews.index')
            ->with('success', 'mksh ulasannya');
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        $destination = Destination::pluck('name', 'id');
        $visit_date  = Carbon::now('Asia/Jakarta');

        return view('reviews.edit', compact('review', 'destination', 'visit_date'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReviewUpdateRequest $request, Review $review)
    {
        $data = $request->validated();

        // Handle image uploads — replace only if a new file is uploaded
        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if it exists
                if ($review->$field) {
                    Storage::disk('public')->delete($review->$field);
                }
                $data[$field] = $request->file($field)->store('reviews', 'public');
            } else {
                // Keep the existing image path
                $data[$field] = $review->$field;
            }
        }

        $review->update($data);

        return redirect()->route('reviews.index')
            ->with('success', 'trmksh');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        // Delete all associated images from storage
        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $field) {
            if ($review->$field) {
                Storage::disk('public')->delete($review->$field);
            }
        }

        $review->delete();

        return redirect()->route('reviews.index')
            ->with('success', 'yah teu jadi...');
    }
}