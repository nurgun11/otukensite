<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Фестиваль Отюкен | Международный этнокультурный фестиваль')</title>
    <meta name="description" content="@yield('description', 'Международный этнокультурный фестиваль Отюкен - объединяем культуры, сохраняем традиции')">
    
    <style>
        body { visibility: hidden; }
    </style>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @stack('styles')
</head>
<body>

    <header class="header">
        <nav class="nav-container">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Отюкен" class="logo-img">
                </a>
            </div>
            <button class="hamburger" aria-label="Меню">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="nav-links">
                <a href="{{ route('home') }}#about" class="nav-link" data-lang="nav-about">О фестивале</a>
                <a href="{{ route('home') }}#news" class="nav-link" data-lang="nav-news">Новости</a>
                <a href="{{ route('home') }}#program" class="nav-link" data-lang="nav-program">Программа</a>
                <a href="{{ route('shop.index') }}" class="nav-link">Магазин</a>
                <a href="{{ route('cart.index') }}" class="nav-link">
                    Корзина 
                    @if(auth()->check() && auth()->user()->cart)
                        @php
                            $cartItemsCount = auth()->user()->cart->items()->sum('quantity');
                        @endphp
                        @if($cartItemsCount > 0)
                            <span class="cart-count">({{ $cartItemsCount }})</span>
                        @endif
                    @endif
                </a>
                <a href="{{ route('home') }}#contact" class="nav-link" data-lang="nav-contact">Контакты</a>
                @auth
                    <a href="{{ route('filament.admin.pages.dashboard') }}" class="nav-link">Админка</a>
                @endauth
                <div class="language-selector">
                    <button class="lang-btn active" data-lang="en">EN</button>
                    <button class="lang-btn" data-lang="tr">TR</button>
                    <button class="lang-btn" data-lang="mn">MN</button>
                    <button class="lang-btn" data-lang="ru">RU</button>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Отюкен" class="footer-logo-img">
                    <span class="footer-logo-text" data-lang="footer-logo">Отюкен</span>
                </div>
                <div class="footer-contact">
                    <p class="contact-address" data-lang="contact-address">Адрес: г. Москва, ул. Примерная, 123</p>
                    <p class="contact-phone" data-lang="contact-phone">+7 (999) 123-45-67</p>
                    <p class="contact-email" data-lang="contact-email">info@otyuken-fest.ru</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="footer-copyright" data-lang="footer-copyright">© 2025 Фестиваль Отюкен. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/translations.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/mobile-menu.js') }}"></script>
    
    @stack('scripts')
</body>
</html>