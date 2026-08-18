<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::all();

        return view('reviews.index', [
            'reviews' => $reviews
        ]);
    }

    public function create()
    {
        return view('reviews.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'place' => 'required|min:2|max:255',
            'category' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'description' => 'required|min:10',
            'image' => 'nullable|url'
        ]);

        $review = new Review();

        $review->title = $request->title;
        $review->place = $request->place;
        $review->category = $request->category;
        $review->rating = $request->rating;
        $review->description = $request->description;
        $review->image = $request->image;
        $review->user_id = auth()->id();

        $review->save();

        return redirect()
            ->route('reviews.index')
            ->with('success', 'Recensione pubblicata correttamente!');
    }
}