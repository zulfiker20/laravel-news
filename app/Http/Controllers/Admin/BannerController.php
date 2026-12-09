<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function AllBanners()
    {
        $banner = Banner::findOrFail(1);
        return view('admin.banner.banner_update', compact('banner'));
    } // End Method 

    public function UpdateBanners(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        if ($request->hasFile('home_one')) {

            $image1 = $request->file('home_one');

            $name1 = time() . '.' . $image1->getClientOriginalExtension();

            $image1->move(public_path('upload/banner'), $name1);

            $banner->update([
                'home_one' => 'upload/banner/' . $name1,
            ]);
        }

        if ($request->hasFile('home_two')) {

            $image2 = $request->file('home_two');

            $name2 = time() . '.' . $image2->getClientOriginalExtension();

            $image2->move(public_path('upload/banner'), $name2);

            $banner->update([
                'home_two' => 'upload/banner/' . $name2,
            ]);
        }
        if ($request->hasFile('home_three')) {

            $image3 = $request->file('home_three');

            $name3 = time() . '.' . $image3->getClientOriginalExtension();

            $image3->move(public_path('upload/banner'), $name3);

            $banner->update([
                'home_three' => 'upload/banner/' . $name3,
            ]);
        }


        if ($request->hasFile('home_four')) {

            $image4 = $request->file('home_four');

            $name4 = time() . '.' . $image4->getClientOriginalExtension();

            $image4->move(public_path('upload/banner'), $name4);

            $banner->update([
                'home_four' => 'upload/banner/' . $name4,
            ]);
        }

        if ($request->hasFile('news_category_one')) {

            $image5 = $request->file('news_category_one');

            $name5 = time() . '.' . $image5->getClientOriginalExtension();

            $image5->move(public_path('upload/banner'), $name5);

            $banner->update([
                'news_category_one' => 'upload/banner/' . $name5,
            ]);
        }

        if ($request->hasFile('news_details_one')) {

            $image6 = $request->file('news_details_one');

            $name6 = time() . '.' . $image6->getClientOriginalExtension();

            $image6->move(public_path('upload/banner'), $name6);

            $banner->update([
                'news_details_one' => 'upload/banner/' . $name6,
            ]);
        }


        return redirect()->back()->with([
            'message' => 'Banner Updated Successfully',
            'alert-type' => 'success'
        ]);
    }
}
