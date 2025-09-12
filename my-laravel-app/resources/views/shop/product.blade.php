@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Product Image -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                @if($product->featured_image)
                    <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-lg mb-4">
                @else
                    <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center mb-4">
                        <span class="text-gray-400 text-lg">Нет изображения</span>
                    </div>
                @endif
                
                @if($product->gallery && count($product->gallery) > 0)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->gallery as $image)
                            <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-20 object-cover rounded cursor-pointer hover:opacity-75">
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Product Info -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                
                <div class="mb-4">
                    <span class="text-sm text-gray-500">Артикул: {{ $product->sku }}</span>
                </div>
                
                <div class="mb-6">
                    @if($product->sale_price && $product->sale_price < $product->price)
                        <div class="flex items-center space-x-3">
                            <span class="text-3xl font-bold text-red-600">{{ number_format($product->sale_price, 0, ',', ' ') }} ₽</span>
                            <span class="text-xl text-gray-500 line-through">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                            <span class="bg-red-100 text-red-800 text-sm font-medium px-2.5 py-0.5 rounded">
                                -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                            </span>
                        </div>
                    @else
                        <span class="text-3xl font-bold text-gray-900">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                    @endif
                </div>
                
                <div class="mb-6">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm font-medium text-gray-700">Наличие:</span>
                        @if($product->stock_quantity > 0)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                В наличии ({{ $product->stock_quantity }} шт.)
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Нет в наличии
                            </span>
                        @endif
                    </div>
                </div>
                
                @if($product->description)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Описание</h3>
                        <div class="text-gray-700 prose max-w-none">
                            {!! $product->description !!}
                        </div>
                    </div>
                @endif
                
                <!-- Add to Cart Form -->
                @if($product->stock_quantity > 0)
                    <div class="mb-6">
                        <form method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <div class="flex items-center space-x-4 mb-4">
                                <label for="quantity" class="text-sm font-medium text-gray-700">Количество:</label>
                                <input type="number" 
                                       id="quantity" 
                                       name="quantity" 
                                       value="1" 
                                       min="1" 
                                       max="{{ min($product->stock_quantity, 10) }}" 
                                       class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            
                            <button type="submit" 
                                    class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 ease-in-out">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                </svg>
                                Добавить в корзину
                            </button>
                        </form>
                    </div>
                @else
                    <div class="mb-6">
                        <button disabled class="w-full bg-gray-400 text-white py-3 px-4 rounded-md cursor-not-allowed">
                            Товар недоступен
                        </button>
                    </div>
                @endif
                
                <!-- Product Details -->
                <div class="border-t pt-6">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-700">Категория:</span>
                            <span class="text-gray-600">{{ $product->category->name ?? 'Не указана' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Статус:</span>
                            <span class="text-gray-600 capitalize">{{ $product->status }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Похожие товары</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow">
                            @if($relatedProduct->featured_image)
                                <img src="{{ $relatedProduct->featured_image }}" alt="{{ $relatedProduct->name }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-400">Нет фото</span>
                                </div>
                            @endif
                            
                            <div class="p-4">
                                <h3 class="font-semibold text-lg mb-2">
                                    <a href="{{ route('shop.product', $relatedProduct->slug) }}" class="hover:text-blue-600">
                                        {{ $relatedProduct->name }}
                                    </a>
                                </h3>
                                
                                <div class="mb-3">
                                    @if($relatedProduct->sale_price && $relatedProduct->sale_price < $relatedProduct->price)
                                        <div class="flex items-center space-x-2">
                                            <span class="text-lg font-bold text-red-600">{{ number_format($relatedProduct->sale_price, 0, ',', ' ') }} ₽</span>
                                            <span class="text-sm text-gray-500 line-through">{{ number_format($relatedProduct->price, 0, ',', ' ') }} ₽</span>
                                        </div>
                                    @else
                                        <span class="text-lg font-bold text-gray-900">{{ number_format($relatedProduct->price, 0, ',', ' ') }} ₽</span>
                                    @endif
                                </div>
                                
                                <a href="{{ route('shop.product', $relatedProduct->slug) }}" 
                                   class="block w-full text-center bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                                    Подробнее
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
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