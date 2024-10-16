<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portal;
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

        View::share([
            'portal' => $portal,
            'categories' => $categories,
        ]);
    }
}
