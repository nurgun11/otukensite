@extends('layouts.app')

@section('title', $product->name . ' | Магазин фестиваля Отюкен')
@section('description', $product->description)

@section('content')
<section class="product-hero">
    <div class="container">
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}">Магазин</a>
            <span>/</span>
            <span>{{ $product->name }}</span>
        </nav>
    </div>
</section>

<section class="product-detail">
    <div class="container">
        <div class="product-layout">
            <div class="product-gallery">
                <div class="main-image">
                    @if($product->featured_image)
                        <img src="{{ Storage::url($product->featured_image) }}" alt="{{ $product->name }}" class="product-main-img">
                    @else
                        <div class="product-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif
                </div>
                
                @if($product->gallery && count($product->gallery) > 0)
                <div class="gallery-thumbnails">
                    @foreach($product->gallery as $image)
                        <img src="{{ Storage::url($image) }}" alt="{{ $product->name }}" class="gallery-thumb">
                    @endforeach
                </div>
                @endif
            </div>
            
            <div class="product-info">
                <h1 class="product-title">{{ $product->name }}</h1>
                
                @if($product->category)
                <p class="product-category">Категория: {{ $product->category->name }}</p>
                @endif
                
                <div class="product-price">
                    @if($product->sale_price)
                        <span class="price-sale">₽{{ number_format($product->sale_price, 0, ',', ' ') }}</span>
                        <span class="price-original">₽{{ number_format($product->price, 0, ',', ' ') }}</span>
                    @else
                        <span class="price-current">₽{{ number_format($product->price, 0, ',', ' ') }}</span>
                    @endif
                </div>
                
                @if($product->description)
                <div class="product-description">
                    <h3>Описание</h3>
                    <p>{{ $product->description }}</p>
                </div>
                @endif
                
                @if($product->sku)
                <div class="product-sku">
                    <strong>Артикул:</strong> {{ $product->sku }}
                </div>
                @endif
                
                <div class="product-stock">
                    @if($product->stock_quantity > 0)
                        <span class="stock-available">В наличии ({{ $product->stock_quantity }} шт.)</span>
                    @else
                        <span class="stock-unavailable">Нет в наличии</span>
                    @endif
                </div>
                
                <div class="product-actions">
                    @auth
                        @if($product->stock_quantity > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="add-to-cart-form">
                            @csrf
                            <div class="quantity-selector">
                                <label for="quantity">Количество:</label>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock_quantity }}">
                            </div>
                            <button type="submit" class="btn btn-primary btn-large">
                                <i class="fas fa-shopping-cart"></i>
                                Добавить в корзину
                            </button>
                        </form>
                        @else
                        <button class="btn btn-disabled btn-large" disabled>
                            Товар недоступен
                        </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-large">
                            <i class="fas fa-shopping-cart"></i>
                            Войти для покупки
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        
        @if($relatedProducts->count() > 0)
        <section class="related-products">
            <h2>Похожие товары</h2>
            <div class="related-grid">
                @foreach($relatedProducts as $relatedProduct)
                <div class="related-card">
                    <div class="related-image">
                        @if($relatedProduct->featured_image)
                            <img src="{{ Storage::url($relatedProduct->featured_image) }}" alt="{{ $relatedProduct->name }}">
                        @else
                            <div class="product-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </div>
                    <div class="related-info">
                        <h3>{{ $relatedProduct->name }}</h3>
                        <div class="related-price">
                            @if($relatedProduct->sale_price)
                                <span class="price-sale">₽{{ number_format($relatedProduct->sale_price, 0, ',', ' ') }}</span>
                            @else
                                <span class="price-current">₽{{ number_format($relatedProduct->price, 0, ',', ' ') }}</span>
                            @endif
                        </div>
                        <a href="{{ route('shop.show', $relatedProduct->slug) }}" class="btn btn-outline">Подробнее</a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</section>

@push('styles')
<style>
.product-hero {
    background: var(--light-bg);
    padding: 100px 0 20px;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #666;
}

.breadcrumb a {
    color: var(--primary-color);
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.product-detail {
    padding: 40px 0;
}

.product-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    margin-bottom: 4rem;
}

.product-gallery {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.main-image {
    width: 100%;
    height: 400px;
    overflow: hidden;
    border-radius: 10px;
    background: var(--light-bg);
}

.product-main-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 3rem;
}

.gallery-thumbnails {
    display: flex;
    gap: 0.5rem;
    overflow-x: auto;
}

.gallery-thumb {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 5px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: border-color 0.3s ease;
}

.gallery-thumb:hover {
    border-color: var(--primary-color);
}

.product-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.product-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin: 0;
}

.product-category {
    color: #666;
    font-size: 1.1rem;
    margin: 0;
}

.product-price {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.price-current,
.price-sale {
    font-size: 2rem;
    font-weight: 700;
    color: var(--secondary-color);
}

.price-original {
    font-size: 1.2rem;
    color: #999;
    text-decoration: line-through;
}

.product-description h3 {
    font-size: 1.3rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.product-description p {
    line-height: 1.6;
    color: #666;
}

.product-sku {
    color: #666;
}

.product-stock {
    font-weight: 600;
}

.stock-available {
    color: #27ae60;
}

.stock-unavailable {
    color: var(--secondary-color);
}

.product-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.quantity-selector label {
    font-weight: 600;
    color: var(--primary-color);
}

.quantity-selector input {
    width: 80px;
    padding: 0.5rem;
    border: 2px solid #ddd;
    border-radius: 5px;
    text-align: center;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

.btn-disabled {
    background: #ccc;
    color: #666;
    cursor: not-allowed;
}

.related-products {
    border-top: 2px solid var(--light-bg);
    padding-top: 3rem;
}

.related-products h2 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 2rem;
    text-align: center;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.related-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.related-card:hover {
    transform: translateY(-5px);
}

.related-image {
    height: 200px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.related-info {
    padding: 1.5rem;
    text-align: center;
}

.related-info h3 {
    font-size: 1.1rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.related-price {
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .product-layout {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .product-title {
        font-size: 2rem;
    }
    
    .main-image {
        height: 300px;
    }
    
    .related-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
}
</style>
@endpush
@endsection
