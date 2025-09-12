@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="text-gray-600 text-lg">{{ $category->description }}</p>
                    @endif
                </div>
                
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                        <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
                            @if($product->featured_image)
                            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                            @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500">Нет фото</span>
                            </div>
                            @endif
                            
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                    <a href="{{ route('shop.product', $product->slug) }}" class="hover:text-blue-600">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                
                                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($product->description, 100) }}</p>
                                
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        @if($product->sale_price)
                                        <span class="text-lg font-bold text-red-600">{{ number_format($product->sale_price, 0, ',', ' ') }} ₽</span>
                                        <span class="text-sm text-gray-500 line-through">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                                        @else
                                        <span class="text-lg font-bold text-gray-900">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                                        @endif
                                    </div>
                                    
                                    <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 text-sm">
                                        В корзину
                                    </button>
                                </div>
                                
                                @if($product->stock_quantity > 0)
                                <p class="text-sm text-green-600 mt-2">В наличии: {{ $product->stock_quantity }} шт.</p>
                                @else
                                <p class="text-sm text-red-600 mt-2">Нет в наличии</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">В этой категории пока нет товаров.</p>
                        <a href="{{ route('shop.index') }}" class="text-blue-600 hover:text-blue-800 mt-4 inline-block">
                            ← Вернуться в магазин
                        </a>
                    </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Категории</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('shop.index') }}" class="text-gray-600 hover:text-blue-600">
                                Все товары
                            </a>
                        </li>
                        @foreach(\App\Models\ProductCategory::all() as $cat)
                        <li>
                            <a href="{{ route('shop.category', $cat->slug) }}" class="text-gray-600 hover:text-blue-600 flex justify-between">
                                <span>{{ $cat->name }}</span>
                                <span class="text-sm text-gray-400">({{ $cat->products->count() }})</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection