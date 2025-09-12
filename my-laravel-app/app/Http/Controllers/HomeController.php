<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestPosts = Post::where('status', 'published')
            ->with('category', 'author')
            ->latest()
            ->limit(3)
            ->get();

        $featuredProducts = Product::where('status', 'active')
            ->with('category')
            ->limit(6)
            ->get();

        return view('home', compact('latestPosts', 'featuredProducts'));
    }
}