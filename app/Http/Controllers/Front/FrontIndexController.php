<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Post;
use DateTime;
use App\Models\VideoGallery;
use App\Models\Livetv;


class FrontIndexController extends Controller
{
    public function index()
    {
        $banner = Banner::findOrFail(1);
        $livetv = Livetv::first();
        $videoGalleries = VideoGallery::latest()->get();

        return view('front.index', compact('banner', 'videoGalleries', 'livetv',));
    }
    // public function SearchByDate(Request $request)
    // {
    //     $request->validate([
    //         'post_date' => 'required|date',
    //     ]);

    //     $date = new DateTime($request->post_date);
    //     $formatDate = $date->format('d-m-Y');
    //     $newnewspost = Post::orderBy('id', 'DESC')->limit(8)->get();
    //     // $newspopular = Post::orderBy('view_count', 'DESC')->limit(8)->get();

    //     $news = Post::where('post_date', $formatDate)
    //         ->latest()
    //         ->get();

    //     return view('front.news.search_by_date', compact('news', 'formatDate', 'newnewspost',));
    // }
    public function SearchByDate(Request $request)
    {
        $request->validate([
            'post_date' => 'required|date',
        ]);

        // Input date: 2026-12-04
        $date = $request->post_date;

        // Display date: 04-12-2026
        $formatDate = \Carbon\Carbon::parse($date)->format('d-m-Y');

        $newnewspost = Post::orderBy('id', 'DESC')
            ->limit(8)
            ->get();

        // Search news by date
        $news = Post::whereDate('post_date', $date)
            ->latest()
            ->paginate(8);

        return view('front.news.search_by_date', compact(
            'news',
            'formatDate',
            'newnewspost'
        ));
    }

    public function search(Request $request)
    {
        $search = $request->search;

        $posts = Post::where('title', 'LIKE', "%{$search}%")
            ->where('status', 1)
            ->latest()
            ->paginate(10);

        return view('front.posts.search', compact('posts', 'search'));
    }
}
