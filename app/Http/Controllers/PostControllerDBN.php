<?php

namespace App\Http\Controllers;

use App\Models\PostDBN;

class PostControllerDBN extends Controller
{
    public function index()
    {
        $posts = PostDBN::with('user')->get();

        return view('postsDBN.indexDBN', compact('posts'));
    }
}
