@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Корзина</h1>
        
        @if($cartItems->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                            <div class="flex items-center justify-between border-b pb-4">
                                <div class="flex items-center space-x-4">
                                    @if($item->product->featured_image)
                                        <img src="{{ $item->product->featured_image }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                            <span class="text-gray-400">Нет фото</span>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <h3 class="font-semibold text-lg">{{ $item->product->name }}</h3>
                                        <p class="text-gray-600">{{ $item->product->sku }}</p>
                                        <p class="text-lg font-bold text-blue-600">
                                            {{ number_format($item->price, 0, ',', ' ') }} ₽
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <form method="POST" action="{{ route('cart.update') }}" class="flex items-center space-x-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="10" class="w-16 px-2 py-1 border rounded">
                                        <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                            Обновить
                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="{{ route('cart.remove') }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                                            Удалить
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6 pt-6 border-t">
                        <div class="flex justify-between items-center">
                            <div class="text-xl font-bold">
                                Итого: {{ number_format($cartItems->sum(function($item) { return $item->price * $item->quantity; }), 0, ',', ' ') }} ₽
                            </div>
                            
                            <div class="space-x-4">
                                <form method="POST" action="{{ route('cart.clear') }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                                        Очистить корзину
                                    </button>
                                </form>
                                
                                <a href="{{ route('shop.checkout.index') }}" class="px-6 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                                    Оформить заказ
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border p-8 text-center">
                <h2 class="text-2xl font-bold text-gray-600 mb-4">Корзина пуста</h2>
                <p class="text-gray-500 mb-6">Добавьте товары в корзину, чтобы оформить заказ</p>
                <a href="{{ route('shop.index') }}" class="px-6 py-3 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Перейти в магазин
                </a>
            </div>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        {{ session('error') }}
    </div>
@endif

<script>
    // Auto-hide success/error messages
    setTimeout(function() {
        const messages = document.querySelectorAll('.fixed.top-4.right-4');
        messages.forEach(function(message) {
            message.style.opacity = '0';
            setTimeout(function() {
                message.remove();
            }, 300);
        });
    }, 3000);
</script>
@endsection