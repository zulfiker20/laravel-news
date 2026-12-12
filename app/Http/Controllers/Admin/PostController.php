<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Session;

class PostController extends Controller
{
    public function postsDetails($slug)
    {
        $posts = Post::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        // related posts
        $relatedPosts = Post::where('category_id', $posts->category_id)
            ->where('id', '!=', $posts->id)
            ->where('status', 1)
            ->latest()
            ->take(5)
            ->get();

        // News View Count
        $postsKey = 'blog_' . $posts->id;

        if (!Session::has($postsKey)) {
            $posts->increment('view_count');

            Session::put($postsKey, true);
        }
        $newnewspost = Post::orderBy('id', 'DESC')->limit(8)->get();
        $newspopular = Post::orderBy('view_count', 'DESC')->limit(8)->get();


        return view('front.posts.news_details', compact('posts', 'relatedPosts', 'postsKey', 'newnewspost', 'newspopular'));
    }
}
