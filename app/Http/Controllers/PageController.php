<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function page($slug)
    {
        $pages = ['about', 'services', 'industries', 'contact', 'implementation', 'experience', 'solutions', 'why-choose-us'];
        if (in_array($slug, $pages)) {
            return view('pages.' . $slug);
        }

        abort(404);
    }
}
