<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VideoGallery;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    // Video Gallery List
    public function index()
    {
        $videoGalleries = VideoGallery::latest()->get();

        return view('admin.video_gallery.index', compact('videoGalleries'));
    }

    // Create Form
    public function create()
    {
        return view('admin.video_gallery.create');
    }

    // Store Video Gallery
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'nullable|string|max:255',
            'url'       => 'nullable|url|max:255',
            'post_date' => 'nullable|date',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('video_galleries', 'public');
        }

        $videoGallery = new VideoGallery();
        $videoGallery->fill($validated);
        $videoGallery->save();

        return redirect()
            ->route('admin.video_gallery.index')
            ->with('success', 'Video Gallery created successfully.');
    }

    // Edit Form
    public function edit(string $id)
    {
        $videoGallery = VideoGallery::findOrFail($id);

        return view('admin.video_gallery.edit', compact('videoGallery'));
    }

    // Update Video Gallery
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'     => 'nullable|string|max:255',
            'url'       => 'nullable|url|max:255',
            'post_date' => 'nullable|date',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $videoGallery = VideoGallery::findOrFail($id);

        if ($request->hasFile('image')) {

            // Delete old image
            if ($videoGallery->image) {
                Storage::disk('public')->delete($videoGallery->image);
            }

            // Upload new image
            $validated['image'] = $request->file('image')
                ->store('video_galleries', 'public');
        }

        $videoGallery->fill($validated);
        $videoGallery->save();

        return redirect()
            ->route('admin.video_gallery.index')
            ->with('success', 'Video Gallery updated successfully.');
    }

    // Delete Video Gallery
    public function destroy(string $id)
    {
        $videoGallery = VideoGallery::findOrFail($id);

        if ($videoGallery->image) {
            Storage::disk('public')->delete($videoGallery->image);
        }

        $videoGallery->delete();

        return redirect()
            ->route('admin.video_gallery.index')
            ->with('success', 'Video Gallery deleted successfully.');
    }
}

