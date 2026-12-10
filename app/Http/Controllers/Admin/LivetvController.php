<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Livetv;
use Illuminate\Support\Facades\File;

class LivetvController extends Controller
{
    public function index()
    {
        $livetv = Livetv::first();
        return view('admin.livetv.index', compact('livetv'));
    }

     public function update(Request $request, $id)
    {
        $request->validate([
            'live_url' => 'nullable|url',
            'live_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $livetv = Livetv::findOrFail($id);

        $livetv->url = $request->live_url;

        if ($request->hasFile('live_image')) {

            // Delete old image
            if ($livetv->image && File::exists(public_path($livetv->image))) {
                File::delete(public_path($livetv->image));
            }

            // Upload new image
            $image = $request->file('live_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('upload/livetv'), $imageName);

            $livetv->image = 'upload/livetv/' . $imageName;
        }

        $livetv->save();

        $notification = [
            'message' => 'Live TV Updated Successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);
    }

    
}
