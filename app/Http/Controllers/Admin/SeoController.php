<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SeoSetting;

class SeoController extends Controller
{
    public function index()
    {
        $seo = SeoSetting::first();
        return view('admin.seo.index', compact('seo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_author' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
        ]);

        $seo = SeoSetting::findOrFail($id);

        $seo->update([
            'meta_title' => $request->meta_title,
            'meta_author' => $request->meta_author,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
        ]);

        return redirect()->back()->with('success', 'SEO Settings Updated Successfully!');
    }
}
