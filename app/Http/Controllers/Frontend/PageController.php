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
        $post = Post::find($id);

        $post->increment('views');
        if (!$post) {
            abort(404);
        }
        return view('frontend.postShow', compact('post'));
    }



    public function search(Request $request)
    {
        $q = $request->input('q');
        if (!$q) {
            return redirect()->back()->with('error', 'Please enter a search term.');
        }

        $categories = Category::where('title', 'LIKE', "%{$q}%")
            ->get();

        $posts = Post::where('title', 'LIKE', "%{$q}%")
            ->orWhere('description', 'LIKE', "%{$q}%")
            ->get();


        if ($categories->count() === 1 && $posts->isEmpty()) {
            return redirect()->route('categoryShow', $categories->first()->slug);
        }

        return view('frontend.search', compact('posts', 'categories', 'q'));
    }


    public function reporterForm()
    {
        return view('frontend.reporterForm');
    }
}
