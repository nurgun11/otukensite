@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
            <div class="p-6 text-center">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Добро пожаловать в наш блог-магазин!</h1>
                <p class="text-lg text-gray-600">Читайте интересные статьи и покупайте качественные товары</p>
            </div>
        </div>

        <!-- Latest Posts -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Последние статьи</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($latestPosts as $post)
                    <div class="border rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-2">
                            <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-2">{{ $post->excerpt }}</p>
                        <div class="text-xs text-gray-500">
                            {{ $post->created_at->format('d.m.Y') }} | {{ $post->author->name }}
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('blog.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Все статьи
                    </a>
                </div>
            </div>
        </div>

        <!-- Featured Products -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Рекомендуемые товары</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    @foreach($featuredProducts as $product)
                    <div class="border rounded-lg p-4 text-center">
                        <h3 class="text-sm font-semibold mb-2">
                            <a href="{{ route('shop.product', $product->slug) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $product->name }}
                            </a>
                        </h3>
                        <p class="text-lg font-bold text-green-600">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                    </div>
                    @endforeach
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('shop.index') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Все товары
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection