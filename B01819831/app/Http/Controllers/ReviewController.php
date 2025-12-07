<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Movie;
use App\Http\Requests\ReviewStoreRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(ReviewStoreRequest $request): RedirectResponse
    {
        $existingReview = Review::where('movie_id', $request->movie_id)
                                ->where('user_id', auth()->id())
                                ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already commented on this movie and cannot submit it again.');
        }

        Review::create([
            'movie_id' => $request->movie_id,
            'user_id' => auth()->id(), 
            'rating' => $request->rating,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comment posted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review): RedirectResponse
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $review->delete();

        return back()->with('success', '评论删除成功。');
    }
}
