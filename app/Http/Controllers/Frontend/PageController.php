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
        $mainImage = Post::orderBy('id', 'desc')->first();

        return view('frontend.index', compact('mainImage'));
    }
}
