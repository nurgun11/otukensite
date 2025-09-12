<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(ProductCategory $category)
    {
        $products = $category->products()
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        return view('shop.category', compact('category', 'products'));
    }
}