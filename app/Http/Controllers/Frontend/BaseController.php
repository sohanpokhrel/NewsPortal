<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FixedAd;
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
        $categories = Category::limit(8)->get();

        $subCategory = Post::first();
        $AllCategories = Category::all();


        $news = Post::orderBy('id', 'desc')->get();
        $posts = Post::orderBy('id', 'desc')->get();

        $FixedAds = FixedAd::orderBy('id', 'desc')->get();
        $SectionAds = SectionAd::orderBy('id', 'desc')->get();

        $randomNews = $posts->sortByDesc('created_at')->take(8)->shuffle();

        View::share([
            'portal' => $portal,
            'AllCategories' => $AllCategories,
            'subCategory' => $subCategory,
            'categories' => $categories,
            'newses' => $news,
            'SectionAds' => $SectionAds,
            'FixedAds' => $FixedAds,
            'randomNews' => $randomNews,
        ]);
    }
}
