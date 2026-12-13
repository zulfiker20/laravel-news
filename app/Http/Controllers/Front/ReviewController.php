<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;



class ReviewController extends Controller
{
    public function StoreReview(Request $request, $post_id)
    {
        $request->validate([
            'comment' => 'required|string|max:255',
        ]);

        Review::create([
            'post_id' => $post_id,
            'user_id' => auth()->id(),
            'comment' => $request->comment,
            'status' => 0,
        ]);

        return redirect()->back()->with('success', 'Comment submitted successfully!');
    }
}
