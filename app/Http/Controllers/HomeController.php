<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Destination;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home', [
        'recentReviews' => Review::latest()->take(3)->get(),
        'recentWishlist' => Destination::where('status','wishlist')
                                ->latest()
                                ->take(3)
                                ->get()
    ]);
    }
}
