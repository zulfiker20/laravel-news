<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class FrontIndexController extends Controller
{
    public function index()
    {
        $banner = Banner::findOrFail(1);
        return view('front.index', compact('banner'));
       
    }
}
