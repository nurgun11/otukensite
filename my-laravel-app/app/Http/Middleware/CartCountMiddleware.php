<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Cart;

class CartCountMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $cartCount = 0;
        
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::id())->first();
            if ($cart) {
                $cartCount = $cart->items()->sum('quantity');
            }
        } else {
            $sessionId = Session::getId();
            $cart = Cart::where('session_id', $sessionId)->first();
            if ($cart) {
                $cartCount = $cart->items()->sum('quantity');
            }
        }
        
        // Передаем количество товаров в корзине во все представления
        view()->share('cartCount', $cartCount);
        
        return $next($request);
    }
}