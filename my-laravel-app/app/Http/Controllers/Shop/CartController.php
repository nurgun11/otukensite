<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = $user->cart;
        $cartItems = $cart ? $cart->items()->with('product')->get() : collect();
        
        return view('shop.cart', compact('cartItems'));
    }
    
    public function add(Request $request, Product $product)
    {
        $user = Auth::user();
        $cart = $user->cart;
        
        if (!$cart) {
            $cart = $user->cart()->create();
        }
        
        $quantity = $request->input('quantity', 1);
        
        // Проверяем, есть ли уже этот товар в корзине
        $existingItem = $cart->items()->where('product_id', $product->id)->first();
        
        if ($existingItem) {
            $existingItem->increment('quantity', $quantity);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price
            ]);
        }
        
        return redirect()->back()->with('success', 'Товар добавлен в корзину');
    }
    
    public function update(Request $request, $itemId)
    {
        $user = Auth::user();
        $cart = $user->cart;
        
        if (!$cart) {
            return redirect()->route('cart.index');
        }
        
        $item = $cart->items()->findOrFail($itemId);
        $quantity = $request->input('quantity', 1);
        
        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }
        
        return redirect()->route('cart.index')->with('success', 'Корзина обновлена');
    }
    
    public function remove($itemId)
    {
        $user = Auth::user();
        $cart = $user->cart;
        
        if (!$cart) {
            return redirect()->route('cart.index');
        }
        
        $item = $cart->items()->findOrFail($itemId);
        $item->delete();
        
        return redirect()->route('cart.index')->with('success', 'Товар удален из корзины');
    }
    
    public function clear()
    {
        $user = Auth::user();
        $cart = $user->cart;
        
        if ($cart) {
            $cart->items()->delete();
        }
        
        return redirect()->route('cart.index')->with('success', 'Корзина очищена');
    }
}