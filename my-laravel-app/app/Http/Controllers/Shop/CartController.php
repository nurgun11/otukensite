<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $cartItems = $cart ? $cart->items()->with('product')->get() : collect();
        
        return view('shop.cart', compact('cartItems'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Проверяем наличие товара
        if ($product->stock_quantity < $request->quantity) {
            return redirect()->back()->with('error', 'Недостаточно товара на складе');
        }

        $cart = $this->getCart();
        
        if (!$cart) {
            $cart = $this->createCart();
        }

        // Проверяем, есть ли уже этот товар в корзине
        $existingItem = $cart->items()->where('product_id', $product->id)->first();
        
        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $request->quantity;
            if ($newQuantity > $product->stock_quantity) {
                return redirect()->back()->with('error', 'Недостаточно товара на складе');
            }
            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->sale_price ?? $product->price,
            ]);
        }

        return redirect()->back()->with('success', 'Товар добавлен в корзину!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $item = CartItem::with('product')->findOrFail($request->item_id);
        
        if ($request->quantity > $item->product->stock_quantity) {
            return redirect()->back()->with('error', 'Недостаточно товара на складе');
        }

        $item->update(['quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Количество обновлено!');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
        ]);

        CartItem::findOrFail($request->item_id)->delete();

        return redirect()->back()->with('success', 'Товар удален из корзины!');
    }

    public function clear()
    {
        $cart = $this->getCart();
        if ($cart) {
            $cart->items()->delete();
        }

        return redirect()->back()->with('success', 'Корзина очищена!');
    }

    private function getCart()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())->first();
        } else {
            $sessionId = Session::getId();
            return Cart::where('session_id', $sessionId)->first();
        }
    }

    private function createCart()
    {
        if (Auth::check()) {
            return Cart::create(['user_id' => Auth::id()]);
        } else {
            return Cart::create(['session_id' => Session::getId()]);
        }
    }
}