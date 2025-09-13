@extends('layouts.app')

@section('title', 'Корзина | Магазин фестиваля Отюкен')
@section('description', 'Ваша корзина покупок')

@section('content')
<section class="cart-hero">
    <div class="container">
        <h1 class="cart-title">Корзина</h1>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}">Магазин</a>
            <span>/</span>
            <span>Корзина</span>
        </nav>
    </div>
</section>

<section class="cart-content">
    <div class="container">
        @if($cartItems->count() > 0)
        <div class="cart-layout">
            <div class="cart-items">
                <h2>Товары в корзине</h2>
                
                @foreach($cartItems as $item)
                <div class="cart-item">
                    <div class="item-image">
                        @if($item->product->featured_image)
                            <img src="{{ Storage::url($item->product->featured_image) }}" alt="{{ $item->product->name }}">
                        @else
                            <div class="product-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="item-info">
                        <h3 class="item-name">{{ $item->product->name }}</h3>
                        <p class="item-category">{{ $item->product->category->name ?? 'Без категории' }}</p>
                        <div class="item-price">
                            @if($item->product->sale_price)
                                <span class="price-sale">₽{{ number_format($item->product->sale_price, 0, ',', ' ') }}</span>
                            @else
                                <span class="price-current">₽{{ number_format($item->price, 0, ',', ' ') }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="item-quantity">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="quantity-form">
                            @csrf
                            @method('PATCH')
                            <label for="quantity-{{ $item->id }}">Количество:</label>
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity-{{ $item->id }}" 
                                   value="{{ $item->quantity }}" 
                                   min="1" 
                                   max="{{ $item->product->stock_quantity }}"
                                   onchange="this.form.submit()">
                        </form>
                    </div>
                    
                    <div class="item-total">
                        <span class="total-price">
                            ₽{{ number_format($item->quantity * ($item->product->sale_price ?? $item->price), 0, ',', ' ') }}
                        </span>
                    </div>
                    
                    <div class="item-actions">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="remove-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-remove" title="Удалить товар">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
                
                <div class="cart-actions">
                    <form action="{{ route('cart.clear') }}" method="POST" class="clear-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline" onclick="return confirm('Очистить корзину?')">
                            <i class="fas fa-trash"></i>
                            Очистить корзину
                        </button>
                    </form>
                    
                    <a href="{{ route('shop.index') }}" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i>
                        Продолжить покупки
                    </a>
                </div>
            </div>
            
            <div class="cart-summary">
                <div class="summary-card">
                    <h3>Итого</h3>
                    
                    <div class="summary-row">
                        <span>Товаров:</span>
                        <span>{{ $cartItems->sum('quantity') }} шт.</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Сумма:</span>
                        <span class="total-amount">
                            ₽{{ number_format($cartItems->sum(function($item) { 
                                return $item->quantity * ($item->product->sale_price ?? $item->price); 
                            }), 0, ',', ' ') }}
                        </span>
                    </div>
                    
                    <div class="summary-actions">
                        <button class="btn btn-primary btn-large" onclick="alert('Функция оформления заказа в разработке')">
                            <i class="fas fa-credit-card"></i>
                            Оформить заказ
                        </button>
                    </div>
                    
                    <div class="summary-note">
                        <p><i class="fas fa-info-circle"></i> Доставка рассчитывается при оформлении заказа</p>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2>Корзина пуста</h2>
            <p>Добавьте товары из нашего магазина</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary btn-large">
                <i class="fas fa-shopping-bag"></i>
                Перейти в магазин
            </a>
        </div>
        @endif
    </div>
</section>

@push('styles')
<style>
.cart-hero {
    background: var(--light-bg);
    padding: 100px 0 20px;
}

.cart-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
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

.cart-content {
    padding: 40px 0;
}

.cart-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
}

.cart-items h2 {
    font-size: 1.8rem;
    color: var(--primary-color);
    margin-bottom: 2rem;
}

.cart-item {
    display: grid;
    grid-template-columns: 100px 1fr auto auto auto;
    gap: 1.5rem;
    align-items: center;
    padding: 1.5rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 1rem;
}

.item-image {
    width: 100px;
    height: 100px;
    overflow: hidden;
    border-radius: 8px;
    background: var(--light-bg);
}

.item-image img {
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
    font-size: 1.5rem;
}

.item-info {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.item-name {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--primary-color);
    margin: 0;
}

.item-category {
    color: #666;
    font-size: 0.9rem;
    margin: 0;
}

.item-price {
    font-weight: 600;
}

.price-current,
.price-sale {
    color: var(--secondary-color);
    font-size: 1.1rem;
}

.item-quantity {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.item-quantity label {
    font-size: 0.9rem;
    color: #666;
}

.item-quantity input {
    width: 80px;
    padding: 0.5rem;
    border: 2px solid #ddd;
    border-radius: 5px;
    text-align: center;
}

.item-total {
    text-align: center;
}

.total-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--secondary-color);
}

.item-actions {
    display: flex;
    justify-content: center;
}

.btn-remove {
    background: var(--secondary-color);
    color: white;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.3s ease;
}

.btn-remove:hover {
    background: #c0392b;
}

.cart-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid var(--light-bg);
}

.summary-card {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 100px;
}

.summary-card h3 {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    text-align: center;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #eee;
}

.summary-row:last-of-type {
    border-bottom: 2px solid var(--primary-color);
    font-weight: 700;
    font-size: 1.2rem;
}

.total-amount {
    color: var(--secondary-color);
    font-size: 1.3rem;
}

.summary-actions {
    margin: 2rem 0;
}

.summary-note {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 5px;
    border-left: 4px solid var(--accent-color);
}

.summary-note p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.summary-note i {
    color: var(--accent-color);
    margin-right: 0.5rem;
}

.empty-cart {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-cart-icon {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 2rem;
}

.empty-cart h2 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.empty-cart p {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 5px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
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

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

@media (max-width: 768px) {
    .cart-layout {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .cart-item {
        grid-template-columns: 80px 1fr;
        grid-template-rows: auto auto auto;
        gap: 1rem;
    }
    
    .item-quantity,
    .item-total,
    .item-actions {
        grid-column: 1 / -1;
        justify-self: center;
    }
    
    .cart-actions {
        flex-direction: column;
    }
    
    .summary-card {
        position: static;
    }
}
</style>
@endpush
@endsection