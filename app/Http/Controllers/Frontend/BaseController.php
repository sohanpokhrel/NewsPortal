<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portal;
use App\Models\Post;
use App\Models\SectionAd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class BaseController extends Controller
{
    //

    public function __construct()
    {
        //
        $portal = Portal::first();
        $categories = Category::limit(7)->get();
        $AllCategories = Category::all();
        $news = Post::orderBy('id', 'desc')->get();
        $SectionAds = SectionAd::all();

        View::share([
            'portal' => $portal,
            'AllCategories' => $AllCategories,
            'categories' => $categories,
            'newses' => $news,
            'SectionAds' => $SectionAds,
        ]);
    }
}
