<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MultiImage;
use Illuminate\Support\Facades\Storage;

class MultiImageController extends Controller
{
    // Show All Images
    public function index()
    {
        $images = MultiImage::latest()->get();

        return view('admin.multi_images.index', compact('images'));
    }

    // Show Create Form
    public function create()
    {
        return view('admin.multi_images.create');
    }

    // Store Multiple Images
    public function store(Request $request)
    {
        $request->validate([
            'multi_images' => 'required|array',
            'multi_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('multi_images')) {

            foreach ($request->file('multi_images') as $image) {

                $path = $image->store('multi_images', 'public');

                MultiImage::create([
                    'photo_gallery' => $path,
                    'post_date' => now()->toDateString(),
                ]);
            }
        }

        return redirect()
            ->route('admin.multi_image.index')
            ->with('success', 'Multiple Images Uploaded Successfully!');
    }

    // Show Edit Form
    public function edit($id)
    {
        $image = MultiImage::findOrFail($id);

        return view('admin.multi_images.edit', compact('image'));
    }

    // Update Image
    public function update(Request $request, $id)
    {
        $request->validate([
            'multi_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image = MultiImage::findOrFail($id);

        if ($request->hasFile('multi_image')) {

            // Delete Old Image
            if ($image->multi_image) {
                Storage::disk('public')->delete($image->multi_image);
            }

            // Upload New Image
            $path = $request->file('multi_image')
                ->store('multi_images', 'public');

            // Update Database
            $image->update([
                'photo_gallery' => $path,
                'post_date' => now()->toDateString(),
            ]);
        }

        return redirect()
            ->route('admin.multi_image.index')
            ->with('success', 'Image Updated Successfully!');
    }

    // Delete Image
    public function destroy($id)
    {
        $image = MultiImage::findOrFail($id);

        // Delete Image From Storage
        if ($image->multi_image) {
            Storage::disk('public')->delete($image->multi_image);
        }

        // Delete From Database
        $image->delete();

        return redirect()
            ->route('admin.multi_image.index')
            ->with('success', 'Image Deleted Successfully!');
    }
}
