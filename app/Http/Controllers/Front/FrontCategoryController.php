<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class FrontCategoryController extends Controller
{
    public function categoryPost($slug)
    {
        $category = Category::where('category_slug', $slug)
            ->firstOrFail();

        $posts = $category->posts()
            ->where('status', 1)
            ->latest()
            ->paginate(10);

        return view('front.category.index', compact(
            'category',
            'posts'
        ));
    }
}
