@extends('layouts.app')

@section('title', 'Магазин')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Магазин</h1>
        
        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow">
                        @if($product->featured_image)
                            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">Нет фото</span>
                            </div>
                        @endif
                        
                        <div class="p-4">
                            <h3 class="font-semibold text-lg mb-2">
                                <a href="{{ route('shop.product', $product->slug) }}" class="hover:text-blue-600">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            <div class="mb-3">
                                @if($product->sale_price && $product->sale_price < $product->price)
                                    <div class="flex items-center space-x-2">
                                        <span class="text-lg font-bold text-red-600">{{ number_format($product->sale_price, 0, ',', ' ') }} ₽</span>
                                        <span class="text-sm text-gray-500 line-through">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                                    </div>
                                @else
                                    <span class="text-lg font-bold text-gray-900">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                                @endif
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="{{ route('shop.product', $product->slug) }}" 
                                   class="flex-1 text-center bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                                    Подробнее
                                </a>
                                
                                @if($product->stock_quantity > 0)
                                    <form method="POST" action="{{ route('cart.add') }}" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition-colors">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="flex-1 bg-gray-400 text-white py-2 px-4 rounded cursor-not-allowed">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Пагинация -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border p-8 text-center">
                <h2 class="text-2xl font-bold text-gray-600 mb-4">Товары не найдены</h2>
                <p class="text-gray-500">В данный момент в магазине нет доступных товаров.</p>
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