<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Review;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{


 // Post List
    public function index()
    {
        $posts = Post::with(['category', 'subcategory', 'user'])
            ->latest()
            ->get();

        return view('admin.post.index', compact('posts'));
    }

    // Create Form
    public function create()
    {
        $categories = Category::all();
        $subcategories = Subcategory::all();

        return view('admin.post.create', compact(
            'categories',
            'subcategories'
        ));
    }

    // Store Post
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',

            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'details' => 'required|string',
            'tags' => 'nullable|string',

            'breaking_news' => 'nullable|boolean',
            'top_slider' => 'nullable|boolean',
            'first_section_three' => 'nullable|boolean',
            'first_section_nine' => 'nullable|boolean',

            'post_date' => 'required|string|max:255',
            'post_month' => 'required|string|max:255',

            'status' => 'nullable|boolean',
        ]);

        // Auto Generate Slug
        $validated['slug'] = Str::slug(
            $request->slug ?: $request->title
        );

        // Ensure Unique Slug
        $originalSlug = $validated['slug'];
        $count = 1;

        while (Post::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count++;
        }

        // Image Upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('posts', 'public');
        }

        // User ID
        $validated['user_id'] = auth()->id();

        // Checkbox Values
        $validated['breaking_news'] = $request->boolean('breaking_news');
        $validated['top_slider'] = $request->boolean('top_slider');
        $validated['first_section_three'] = $request->boolean('first_section_three');
        $validated['first_section_nine'] = $request->boolean('first_section_nine');
        $validated['status'] = $request->boolean('status', true);

        $post = new Post();
        $post->fill($validated);
        $post->save();

        return redirect()
            ->route('post.index')
            ->with('success', 'Post created successfully.');
    }

    // Edit Form
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);

        $categories = Category::all();
        $subcategories = Subcategory::all();

        return view('admin.post.edit', compact(
            'post',
            'categories',
            'subcategories'
        ));
    }

    // Update Post
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',

            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('posts', 'slug')->ignore($id),
            ],

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'details' => 'required|string',
            'tags' => 'nullable|string',

            'breaking_news' => 'nullable|boolean',
            'top_slider' => 'nullable|boolean',
            'first_section_three' => 'nullable|boolean',
            'first_section_nine' => 'nullable|boolean',

            'post_date' => 'required|string|max:255',
            'post_month' => 'required|string|max:255',

            'status' => 'nullable|boolean',
        ]);

        $post = Post::findOrFail($id);

        // Slug
        $validated['slug'] = Str::slug(
            $request->slug ?: $request->title
        );

        // Image Update
        if ($request->hasFile('image')) {

            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }

            $validated['image'] = $request->file('image')
                ->store('posts', 'public');
        }

        // Checkbox Values
        $validated['breaking_news'] = $request->boolean('breaking_news');
        $validated['top_slider'] = $request->boolean('top_slider');
        $validated['first_section_three'] = $request->boolean('first_section_three');
        $validated['first_section_nine'] = $request->boolean('first_section_nine');
        $validated['status'] = $request->boolean('status');

        $post->fill($validated);
        $post->save();

        return redirect()
            ->route('post.index')
            ->with('success', 'Post updated successfully.');
    }

    // Delete Post
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()
            ->route('post.index')
            ->with('success', 'Post deleted successfully.');
    }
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
            // comments
        $reviews = Review::where('status', 1)->where('post_id', $posts->id)->latest()->get();

        // News View Count
        $postsKey = 'blog_' . $posts->id;

        if (!Session::has($postsKey)) {
            $posts->increment('view_count');

            Session::put($postsKey, true);
        }
        $newnewspost = Post::orderBy('id', 'DESC')->limit(8)->get();
        $newspopular = Post::orderBy('view_count', 'DESC')->limit(8)->get();


        return view('front.posts.news_details', compact('posts', 'relatedPosts', 'postsKey', 'newnewspost', 'newspopular', 'reviews'));
    }

    public function ReporterNews($id)
    {

        $reporter = User::findOrFail($id);

        $news = Post::where('user_id', $id)->latest()
                ->paginate(10);
        return view('front.reporter.reporter_news_post', compact('reporter', 'news'));
    } // End Method
}
