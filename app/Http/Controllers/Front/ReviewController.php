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

    public function PendingReview()
    {

        $review = Review::where('status', 0)->orderBy('id', 'DESC')->get();
        return view('admin.review.pending_review', compact('review'));
    }

    public function ApproveReview($id)
    {

        Review::where('id', $id)->update(['status' => 1]);

        $notification = array(
            'message' => 'Review Approved Successfully',
            'alert-type' => 'success'

        );

        return redirect()->back()->with($notification);
    }

    public function PublishedReview(){

        $review = Review::where('status',1)->orderBy('id','DESC')->get();
        return view('admin.review.publish_review',compact('review'));

    }// End Method

    public function DeleteReview($id){

        Review::findOrFail($id)->delete();

         $notification = array(
            'message' => 'Review Deleted Successfully',
            'alert-type' => 'success'

        );

        return redirect()->back()->with($notification);


    }// End Method
}
