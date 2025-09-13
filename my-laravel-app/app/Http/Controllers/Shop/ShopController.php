<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        
        // Фильтр по категории
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Поиск
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        
        // Сортировка
        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');
        
        switch ($sort) {
            case 'price':
                $query->orderBy('price', $direction);
                break;
            case 'name':
            default:
                $query->orderBy('name', $direction);
                break;
        }
        
        $products = $query->paginate(12);
        $categories = ProductCategory::all();
        
        return view('shop.index', compact('products', 'categories'));
    }
    
    public function show(Product $product)
    {
        $relatedProducts = Product::where('category_id', $product->category_id)
                                 ->where('id', '!=', $product->id)
                                 ->take(4)
                                 ->get();
        
        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
