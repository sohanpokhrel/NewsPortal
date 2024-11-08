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
        if (!$post) {
            abort(404);
        }
        return view('frontend.postShow', compact('post'));
    }


    public function search(Request $request)
    {
        $query = $request->input('query');
        if (!$query) {
            return redirect()->back()->with('error', 'Please enter a search term.');
        }

        $posts = Post::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        $categories = Category::where('title', 'LIKE', "%{$query}%")
            ->get();

        if ($posts->isEmpty() && $categories->isEmpty()) {
            abort(404, 'No search results found.');
        }

        return view('frontend.search', compact('posts', 'categories', 'query'));
    }
}
