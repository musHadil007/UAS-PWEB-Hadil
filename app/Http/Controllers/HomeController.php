<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'category'])->latest()->paginate(6);
        $categories = Category::withCount('posts')->get();

        return view('home.index', compact('posts', 'categories'));
    }

    public function show(string $slug)
    {
        $post = Post::with(['user', 'category'])->where('slug', $slug)->firstOrFail();
        $categories = Category::withCount('posts')->get();

        return view('home.show', compact('post', 'categories'));
    }
}
