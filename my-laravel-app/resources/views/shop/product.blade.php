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
                        <span class="text-gray-500 text-lg">Изображение отсутствует</span>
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
                
                <div class="flex items-center space-x-4 mb-6">
                    @if($product->sale_price)
                        <span class="text-3xl font-bold text-red-600">{{ number_format($product->sale_price, 0, ',', ' ') }} ₽</span>
                        <span class="text-xl text-gray-500 line-through">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm font-medium">
                            Скидка {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                        </span>
                    @else
                        <span class="text-3xl font-bold text-gray-900">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                    @endif
                </div>
                
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Описание</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Характеристики</h3>
                    <ul class="space-y-2 text-gray-600">
                        <li><span class="font-medium">Артикул:</span> {{ $product->sku }}</li>
                        <li><span class="font-medium">Категория:</span> 
                            <a href="{{ route('shop.category', $product->category->slug) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $product->category->name }}
                            </a>
                        </li>
                        <li><span class="font-medium">Наличие:</span> 
                            @if($product->stock_quantity > 0)
                                <span class="text-green-600 font-medium">В наличии ({{ $product->stock_quantity }} шт.)</span>
                            @else
                                <span class="text-red-600 font-medium">Нет в наличии</span>
                            @endif
                        </li>
                    </ul>
                </div>
                
                <div class="flex items-center space-x-4 mb-6">
                    <div class="flex items-center">
                        <label for="quantity" class="text-sm font-medium text-gray-700 mr-2">Количество:</label>
                        <select id="quantity" class="border border-gray-300 rounded px-3 py-1 text-sm">
                            @for($i = 1; $i <= min($product->stock_quantity, 10); $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                
                <div class="flex space-x-4">
                    @if($product->stock_quantity > 0)
                        <button class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 font-medium flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                            </svg>
                            В корзину
                        </button>
                    @else
                        <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-lg font-medium cursor-not-allowed">
                            Нет в наличии
                        </button>
                    @endif
                    
                    <button class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50 font-medium">
                        В избранное
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Похожие товары</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
                    @if($relatedProduct->featured_image)
                    <img src="{{ $relatedProduct->featured_image }}" alt="{{ $relatedProduct->name }}" class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">Нет фото</span>
                    </div>
                    @endif
                    
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            <a href="{{ route('shop.product', $relatedProduct->slug) }}" class="hover:text-blue-600">
                                {{ $relatedProduct->name }}
                            </a>
                        </h3>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                @if($relatedProduct->sale_price)
                                <span class="text-lg font-bold text-red-600">{{ number_format($relatedProduct->sale_price, 0, ',', ' ') }} ₽</span>
                                <span class="text-sm text-gray-500 line-through">{{ number_format($relatedProduct->price, 0, ',', ' ') }} ₽</span>
                                @else
                                <span class="text-lg font-bold text-gray-900">{{ number_format($relatedProduct->price, 0, ',', ' ') }} ₽</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection