@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <article class="bg-white rounded-lg shadow-sm border p-8">
            <!-- Post Header -->
            <header class="mb-8">
                <div class="flex items-center text-sm text-gray-500 mb-4">
                    <span>{{ $post->created_at->format('d.m.Y') }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ $post->author->name }}</span>
                    <span class="mx-2">•</span>
                    <a href="{{ route('blog.category', $post->category->slug) }}" class="text-blue-600 hover:text-blue-800">
                        {{ $post->category->name }}
                    </a>
                </div>
                
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
                
                @if($post->featured_image)
                <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-64 object-cover rounded-lg mb-6">
                @endif
            </header>
            
            <!-- Post Content -->
            <div class="prose max-w-none mb-8">
                {!! $post->content !!}
            </div>
            
            <!-- Tags -->
            @if($post->tags->count() > 0)
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Теги:</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($post->tags as $tag)
                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                        {{ $tag->name }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Comments Section -->
            <div class="border-t pt-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">Комментарии ({{ $post->comments->count() }})</h3>
                
                @if($post->comments->count() > 0)
                    <div class="space-y-4 mb-8">
                        @foreach($post->comments as $comment)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="flex items-center mb-2">
                                <span class="font-medium text-gray-900">{{ $comment->user->name }}</span>
                                <span class="text-sm text-gray-500 ml-2">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                            </div>
                            <p class="text-gray-700">{{ $comment->content }}</p>
                        </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- Add Comment Form -->
                @auth
                <form method="POST" action="{{ route('blog.comments.store', $post) }}" class="bg-gray-50 p-6 rounded-lg">
                    @csrf
                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Добавить комментарий:</label>
                        <textarea name="content" id="content" rows="4" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Отправить комментарий
                    </button>
                </form>
                @else
                <p class="text-gray-500">Войдите в систему, чтобы оставить комментарий.</p>
                @endauth
            </div>
        </article>
        
        <!-- Related Posts -->
        @if($relatedPosts->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Похожие статьи</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $relatedPost)
                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <h3 class="text-lg font-semibold mb-2">
                        <a href="{{ route('blog.show', $relatedPost->slug) }}" class="text-blue-600 hover:text-blue-800">
                            {{ $relatedPost->title }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm">{{ $relatedPost->excerpt }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection