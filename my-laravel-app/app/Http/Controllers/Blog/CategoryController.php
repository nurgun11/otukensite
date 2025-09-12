<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $posts = $category->posts()
            ->where('status', 'published')
            ->with('author', 'tags')
            ->latest()
            ->paginate(10);

        return view('blog.category', compact('category', 'posts'));
    }
}