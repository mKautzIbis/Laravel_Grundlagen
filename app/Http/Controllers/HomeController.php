<?php

namespace App\Http\Controllers;

use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::simplePaginate(10);
        //dd($post->author->name); //..Dump and Die
        return view('welcome',['posts' => $posts]);
    }
}
