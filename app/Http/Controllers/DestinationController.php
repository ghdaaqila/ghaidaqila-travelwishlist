<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\DestinationStoreRequest;
use App\Http\Requests\DestinationUpdateRequest;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $destinations = Destination::latest()->paginate(15);
        $category = Category::pluck('category', 'id');
        return view('destinations.index', compact('destinations', 'category'))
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
    public function store(DestinationStoreRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            
            // Manually inject the path into the validated array
            $validated['image'] = 'images/' . $filename;
        } else {
            $validated['image'] = 'images/default.png';
        }

        Destination::create($validated);

        return redirect()->route('destinations.index')
            ->with('success', 'cpat brangkat yh');
    }
    /**
     * Display the specified resource.
     */
    public function show(Destination $destination)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Destination $destination)
    {
        $category = Category::pluck('category', 'id');
        return view('destinations.index', compact('destination', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DestinationUpdateRequest $request, Destination $destination)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            
            // Update the validated array with the new path
            $validated['image'] = 'images/' . $filename;

            // Delete old image if it exists and isn't the default
            if ($destination->image && 
                $destination->image !== 'images/default.png' && 
                file_exists(public_path($destination->image))) {
                unlink(public_path($destination->image));
            }
        } else {
            // IMPORTANT: Remove image from validated data if no new file is uploaded
            // This prevents overwriting the existing DB value with null
            unset($validated['image']);
        }

        $destination->update($validated);

        return redirect()->route('destinations.index')
            ->with('success', 'gpp, smanhat yh');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Destination $destination)
    {
        $destination->delete();
        return redirect()->route('destinations.index')
            ->with('success', 'yah teu jadi...');
    }
}