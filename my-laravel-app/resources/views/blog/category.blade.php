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
                
                @if($posts->count() > 0)
                    <div class="space-y-8">
                        @foreach($posts as $post)
                        <article class="bg-white rounded-lg shadow-sm border p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-4">
                                <span>{{ $post->created_at->format('d.m.Y') }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $post->author->name }}</span>
                            </div>
                            
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                                <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-blue-600">
                                    {{ $post->title }}
                                </a>
                            </h2>
                            
                            <p class="text-gray-600 mb-4">{{ $post->excerpt }}</p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($post->tags as $tag)
                                    <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-sm">
                                        {{ $tag->name }}
                                    </span>
                                    @endforeach
                                </div>
                                
                                <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                    Читать далее →
                                </a>
                            </div>
                        </article>
                        @endforeach
                    </div>
                    
                    <div class="mt-8">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">В этой категории пока нет статей.</p>
                        <a href="{{ route('blog.index') }}" class="text-blue-600 hover:text-blue-800 mt-4 inline-block">
                            ← Вернуться к блогу
                        </a>
                    </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Навигация</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('blog.index') }}" class="text-gray-600 hover:text-blue-600">
                                Все статьи
                            </a>
                        </li>
                        @foreach(\App\Models\Category::all() as $cat)
                        <li>
                            <a href="{{ route('blog.category', $cat->slug) }}" class="text-gray-600 hover:text-blue-600 flex justify-between">
                                <span>{{ $cat->name }}</span>
                                <span class="text-sm text-gray-400">({{ $cat->posts->count() }})</span>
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