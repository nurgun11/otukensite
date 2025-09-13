@extends('layouts.app')

@section('title', 'Магазин | Фестиваль Отюкен')
@section('description', 'Купить сувениры и товары фестиваля Отюкен')

@section('content')
<section class="shop-hero">
    <div class="container">
        <h1 class="shop-title">Магазин фестиваля</h1>
        <p class="shop-subtitle">Сувениры, национальные товары и атрибутика фестиваля Отюкен</p>
    </div>
</section>

<section class="shop-content">
    <div class="container">
        <div class="shop-filters">
            <form method="GET" action="{{ route('shop.index') }}" class="filters-form">
                <div class="filter-group">
                    <label for="search">Поиск:</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Поиск товаров...">
                </div>
                
                <div class="filter-group">
                    <label for="category">Категория:</label>
                    <select name="category" id="category">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sort">Сортировка:</label>
                    <select name="sort" id="sort">
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>По названию</option>
                        <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>По цене</option>
                    </select>
                    <select name="direction" id="direction">
                        <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>По возрастанию</option>
                        <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>По убыванию</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Применить</button>
            </form>
        </div>
        
        <div class="products-grid">
            @forelse($products as $product)
            <div class="product-card">
                <div class="product-image">
                    @if($product->featured_image)
                        <img src="{{ Storage::url($product->featured_image) }}" alt="{{ $product->name }}" class="product-img">
                    @else
                        <div class="product-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif
                    @if($product->sale_price)
                        <span class="product-sale">Скидка</span>
                    @endif
                </div>
                <div class="product-info">
                    <h3 class="product-name">{{ $product->name }}</h3>
                    <p class="product-category">{{ $product->category->name ?? 'Без категории' }}</p>
                    <div class="product-price">
                        @if($product->sale_price)
                            <span class="price-sale">₽{{ number_format($product->sale_price, 0, ',', ' ') }}</span>
                            <span class="price-original">₽{{ number_format($product->price, 0, ',', ' ') }}</span>
                        @else
                            <span class="price-current">₽{{ number_format($product->price, 0, ',', ' ') }}</span>
                        @endif
                    </div>
                    <div class="product-actions">
                        <a href="{{ route('shop.show', $product->slug) }}" class="btn btn-outline">Подробнее</a>
                        @auth
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="add-to-cart-form">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary">В корзину</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">В корзину</a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="no-products">
                <i class="fas fa-search"></i>
                <h3>Товары не найдены</h3>
                <p>Попробуйте изменить параметры поиска</p>
            </div>
            @endforelse
        </div>
        
        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>
    </div>
</section>

@push('styles')
<style>
.shop-hero {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 100px 0 60px;
    text-align: center;
}

.shop-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.shop-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
}

.shop-content {
    padding: 60px 0;
}

.shop-filters {
    background: var(--light-bg);
    padding: 2rem;
    border-radius: 10px;
    margin-bottom: 3rem;
}

.filters-form {
    display: flex;
    gap: 2rem;
    align-items: end;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.filter-group label {
    font-weight: 600;
    color: var(--primary-color);
}

.filter-group input,
.filter-group select {
    padding: 0.75rem;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.product-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.product-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.product-img {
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
    background: var(--light-bg);
    color: #999;
    font-size: 2rem;
}

.product-sale {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--secondary-color);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    font-size: 0.8rem;
    font-weight: 600;
}

.product-info {
    padding: 1.5rem;
}

.product-name {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--primary-color);
}

.product-category {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.product-price {
    margin-bottom: 1rem;
}

.price-current,
.price-sale {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--secondary-color);
}

.price-original {
    font-size: 1rem;
    color: #999;
    text-decoration: line-through;
    margin-left: 0.5rem;
}

.product-actions {
    display: flex;
    gap: 0.5rem;
}

.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 5px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-primary {
    background: var(--secondary-color);
    color: white;
}

.btn-primary:hover {
    background: #c0392b;
}

.btn-outline {
    background: transparent;
    color: var(--primary-color);
    border: 2px solid var(--primary-color);
}

.btn-outline:hover {
    background: var(--primary-color);
    color: white;
}

.no-products {
    grid-column: 1 / -1;
    text-align: center;
    padding: 3rem;
    color: #666;
}

.no-products i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #ddd;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
}

@media (max-width: 768px) {
    .filters-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1rem;
    }
    
    .shop-title {
        font-size: 2rem;
    }
}
</style>
@endpush
@endsection