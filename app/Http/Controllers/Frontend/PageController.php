<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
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

    public function categoryShow($slug)
    {
        $category = Category::where('slug', $slug)->first();
        $posts = $category->posts()->orderBy('id', 'desc')->paginate(10);

        if (!$category) {
            abort(404);
        }

        return view('frontend.categoryShow', compact('category', 'posts'));
    }

    public function postShow($id)
    {
        $news = Post::find($id);
        if (!$news) {
            abort(404);
        }
        return view('frontend.postShow', compact('news'));
    }
}
