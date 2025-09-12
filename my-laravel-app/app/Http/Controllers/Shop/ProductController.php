<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('status', 'active')
            ->paginate(12);
            
        $categories = ProductCategory::all();
        
        return view('shop.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        // Получаем похожие товары
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->limit(4)
            ->get();
            
        return view('shop.product', compact('product', 'relatedProducts'));
    }
}