<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Post;
use DateTime;
use App\Models\VideoGallery;
use App\Models\Livetv;
use App\Models\Category;


class FrontIndexController extends Controller
{
    public function index()
    {
        $banner = Banner::findOrFail(1);
        $livetv = Livetv::first();
        $videoGalleries = VideoGallery::latest()->get();

        $skip_cat_0 = Category::skip(0)->first();
        $skip_news_0 = Post::where('status', 1)->where('category_id', $skip_cat_0->id)->orderBy('id', 'DESC')->limit(5)->get();

        $skip_cat_2 = Category::skip(2)->first();
        $skip_news_2 = Post::where('status', 1)->where('category_id', $skip_cat_2->id)->orderBy('id', 'DESC')->limit(6)->get();

        $skip_cat_3 = Category::skip(3)->first();
        $skip_news_3 = Post::where('status', 1)->where('category_id', $skip_cat_3->id)->orderBy('id', 'DESC')->limit(6)->get();

        $skip_cat_4 = Category::skip(4)->first();
        $skip_news_4 = Post::where('status', 1)->where('category_id', $skip_cat_4->id)->orderBy('id', 'DESC')->limit(6)->get();


        $skip_cat_5 = Category::skip(5)->first();
        $skip_news_5 = Post::where('status', 1)->where('category_id', $skip_cat_5->id)->orderBy('id', 'DESC')->limit(6)->get();

        $skip_cat_8 = Category::skip(8)->first();
        $skip_news_8 = Post::where('status', 1)->where('category_id', $skip_cat_8->id)->orderBy('id', 'DESC')->limit(6)->get();

        return view('front.index', compact('banner', 'videoGalleries', 'livetv', 'skip_cat_0', 'skip_news_0', 'skip_cat_2', 'skip_news_2', 'skip_cat_3', 'skip_news_3', 'skip_cat_4', 'skip_news_4', 'skip_cat_5', 'skip_news_5','skip_cat_8', 'skip_news_8'));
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
