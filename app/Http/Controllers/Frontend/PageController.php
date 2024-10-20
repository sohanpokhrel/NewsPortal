<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PageController extends BaseController
{
    //
    public function home()
    {
        $mainImage = Post::first();

        return view('frontend.index', compact('mainImage'));
    }
}
