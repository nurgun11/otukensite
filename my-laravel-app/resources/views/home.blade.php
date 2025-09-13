@extends('layouts.app')

@section('title', 'Фестиваль Отюкен | Международный этнокультурный фестиваль')
@section('description', 'Международный этнокультурный фестиваль Отюкен - объединяем культуры, сохраняем традиции')

@section('content')
<section class="hero">
    <div class="hero-content">
        <img src="{{ asset('images/otuken-logo.png') }}" alt="Отюкен орнамент" class="otuken-hero-logo">

        <div class="hero-text">
            <h1 class="hero-title" data-lang="hero-title">Международный этнокультурный фестиваль Отюкен</h1>
            <p class="hero-date" data-lang="hero-date-ru">7 августа 2025 г.</p>
            <p class="hero-date" data-lang="hero-date-en" style="display:none;">August 7, 2025</p>
            <p class="hero-date" data-lang="hero-date-mn" style="display:none;">2025 оны 8-р сарын 7</p>
            <p class="hero-date" data-lang="hero-date-tr" style="display:none;">7 Ağustos 2025</p>
            <p class="hero-subtitle" data-lang="hero-subtitle-ru">Объединяем культуры, сохраняем традиции</p>
            <p class="hero-subtitle" data-lang="hero-subtitle-en" style="display:none;">Uniting cultures, preserving traditions</p>
            <p class="hero-subtitle" data-lang="hero-subtitle-mn" style="display:none;">Соёлыг нэгтгэн, уламжлалыг хадгална</p>
            <p class="hero-subtitle" data-lang="hero-subtitle-tr" style="display:none;">Kültürleri birleştiriyor, gelenekleri yaşatıyoruz</p>
            <a href="#registration" class="cta-button" data-action="register" data-lang="hero-cta">Зарегистрироваться</a>
        </div>
    </div>
</section>

<section id="about" class="about">
    <div class="container">
        <h2 class="section-title" data-lang="about-title">О фестивале</h2>
        <div class="about-content">
            <p class="about-text" data-lang="about-text">
                Фестиваль Отюкен — это масштабное событие, объединяющее тюркские и монгольские народы. В программе: обряды очищения и поклонения, массовые танцы, концерты с национальными инструментами и горловым пением, конные парады и спортивные состязания, мастер-классы по ремёслам и национальной кухне, дегустации, исторические реконструкции, показ костюмов и исполнение эпосов. Это уникальная площадка для живого культурного обмена, сохранения и развития традиций, искусства и ремёсел.
            </p>
        </div>
    </div>
</section>

<section id="news" class="news">
    <div class="container">
        <h2 class="section-title" data-lang="news-title">Новости</h2>
        <div class="news-grid">
            @forelse($posts ?? [] as $post)
            <div class="news-card">
                <div class="news-image">
                    @if($post->featured_image)
                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="news-img">
                    @else
                        <img src="{{ asset('images/news/placeholder.html') }}" alt="{{ $post->title }}" class="news-img">
                    @endif
                </div>
                <div class="news-content">
                    <h3 class="news-card-title">{{ $post->title }}</h3>
                    <p class="news-date">{{ $post->created_at->format('d.m.Y') }}</p>
                    <p class="news-text">{{ Str::limit($post->excerpt, 150) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="news-link" data-lang="news-more-link">Подробнее</a>
                </div>
            </div>
            @empty
            <div class="news-card">
                <div class="news-image">
                    <img src="{{ asset('images/news/placeholder.html') }}" alt="Новость 1" class="news-img">
                </div>
                <div class="news-content">
                    <h3 class="news-card-title" data-lang="news1-title">Открыта регистрация участников</h3>
                    <p class="news-date" data-lang="news1-date">15 марта 2025</p>
                    <p class="news-text" data-lang="news1-text">Мы рады сообщить, что открыта регистрация для участников фестиваля Отюкен 2025. Заполните форму регистрации, чтобы принять участие в этом уникальном культурном событии.</p>
                    <a href="#registration" class="news-link" data-lang="news-register-link">Зарегистрироваться</a>
                </div>
            </div>
            <div class="news-card">
                <div class="news-image">
                    <img src="{{ asset('images/news/placeholder.html') }}" alt="Новость 2" class="news-img">
                </div>
                <div class="news-content">
                    <h3 class="news-card-title" data-lang="news2-title">Объявлены почетные гости фестиваля</h3>
                    <p class="news-date" data-lang="news2-date">10 февраля 2025</p>
                    <p class="news-text" data-lang="news2-text">Мы с гордостью объявляем список почетных гостей, которые примут участие в фестивале Отюкен 2025. Среди них известные деятели культуры, искусства и науки из разных стран.</p>
                    <a href="#" class="news-link" data-lang="news-more-link">Подробнее</a>
                </div>
            </div>
            <div class="news-card">
                <div class="news-image">
                    <img src="{{ asset('images/news/placeholder.html') }}" alt="Новость 3" class="news-img">
                </div>
                <div class="news-content">
                    <h3 class="news-card-title" data-lang="news3-title">Расширенная программа фестиваля</h3>
                    <p class="news-date" data-lang="news3-date">5 января 2025</p>
                    <p class="news-text" data-lang="news3-text">В этом году программа фестиваля значительно расширена. Добавлены новые мастер-классы, выступления и спортивные состязания. Ознакомьтесь с полным расписанием мероприятий.</p>
                    <a href="#program" class="news-link" data-lang="news-program-link">Программа</a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section id="program" class="program">
    <div class="container">
        <h2 class="section-title" data-lang="program-title">Программа фестиваля</h2>
        <div class="program-grid">
            <div class="program-card">
                <i class="fas fa-fire program-icon"></i>
                <h3 data-lang="program-ceremonies-ru">Обряды и церемонии</h3>
                <h3 data-lang="program-ceremonies-en" style="display: none;">Ceremonies and Rituals</h3>
                <h3 data-lang="program-ceremonies-mn" style="display: none;">Зан үйл, ёслол</h3>
                <h3 data-lang="program-ceremonies-tr" style="display: none;">Törenler ve Ritüeller</h3>
                <p data-lang="program-ceremonies-desc-ru">Обряд очищения, поклонения Солнцу и Луне, массовые танцы, торжественное открытие и закрытие фестиваля.</p>
                <p data-lang="program-ceremonies-desc-en" style="display: none;">Purification ceremony, Sun and Moon worship, mass dances, grand opening and closing of the festival.</p>
                <p data-lang="program-ceremonies-desc-mn" style="display: none;">Ариусгах зан үйл, Нар, Сарны мөргөл, олон хүний бүжиг, фестивалийн баяр ёслолын нээлт, хаалт.</p>
                <p data-lang="program-ceremonies-desc-tr" style="display: none;">Arındırma töreni, Güneş ve Ay'a tapınma, toplu danslar, festivalin görkemli açılışı ve kapanışı.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-music program-icon"></i>
                <h3 data-lang="program-music-ru">Музыка, танцы и эпосы</h3>
                <h3 data-lang="program-music-en" style="display: none;">Music, Dances and Epics</h3>
                <h3 data-lang="program-music-mn" style="display: none;">Хөгжим, бүжиг, тууль</h3>
                <h3 data-lang="program-music-tr" style="display: none;">Müzik, Danslar ve Destanlar</h3>
                <p data-lang="program-music-desc-ru">Концерты, национальные инструменты, горловое пение, народные танцы, исполнение эпосов и улигеров.</p>
                <p data-lang="program-music-desc-en" style="display: none;">Concerts, national instruments, throat singing, folk dances, performance of epics and uligers.</p>
                <p data-lang="program-music-desc-mn" style="display: none;">Концерт, үндэсний хөгжмийн зэмсэг, хөөмий, ардын бүжиг, тууль, үлгэр дуулалт.</p>
                <p data-lang="program-music-desc-tr" style="display: none;">Konserler, ulusal enstrümanlar, boğaz şarkısı, halk dansları, destan ve uliger performansları.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-horse program-icon"></i>
                <h3 data-lang="program-sports-ru">Конные и спортивные шоу</h3>
                <h3 data-lang="program-sports-en" style="display: none;">Equestrian and Sports Shows</h3>
                <h3 data-lang="program-sports-mn" style="display: none;">Морин болон спортын үзүүлбэр</h3>
                <h3 data-lang="program-sports-tr" style="display: none;">Atlı ve Spor Gösterileri</h3>
                <p data-lang="program-sports-desc-ru">Конные парады, стрельба из лука, орлиная охота, скачки, мас-рестлинг, национальная борьба.</p>
                <p data-lang="program-sports-desc-en" style="display: none;">Horse parades, archery, eagle hunting, horse racing, mas-wrestling, national wrestling.</p>
                <p data-lang="program-sports-desc-mn" style="display: none;">Морин жагсаал, сум харвах, бүргэдээр агнах, уралдаан, мас-рестлинг, үндэсний бөх.</p>
                <p data-lang="program-sports-desc-tr" style="display: none;">At geçit törenleri, okçuluk, kartal avcılığı, at yarışları, mas-güreşi, ulusal güreş.</p>
            </div>
            <div class="program-card">
                <i class="fas fa-utensils program-icon"></i>
                <h3 data-lang="program-crafts-ru">Кулинария и ремёсла</h3>
                <h3 data-lang="program-crafts-en" style="display: none;">Culinary Arts and Crafts</h3>
                <h3 data-lang="program-crafts-mn" style="display: none;">Хоолны урлаг, гар урлал</h3>
                <h3 data-lang="program-crafts-tr" style="display: none;">Mutfak Sanatları ve El Sanatları</h3>
                <p data-lang="program-crafts-desc-ru">Дегустация блюд, мастер-классы по кухне, изготовление луков и хомусов, настольные игры, ремесленные мастер-классы.</p>
                <p data-lang="program-crafts-desc-en" style="display: none;">Food tasting, culinary workshops, bow and khomus making, board games, craft workshops.</p>
                <p data-lang="program-crafts-desc-mn" style="display: none;">Хоолны амталга, хоолны мастер класс, нум, хомус хийх, ширээний тоглоом, гар урлалын мастер класс.</p>
                <p data-lang="program-crafts-desc-tr" style="display: none;">Yemek tadımı, mutfak atölyeleri, yay ve khomus yapımı, masa oyunları, el sanatları atölyeleri.</p>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="contact">
    <div class="container">
        <h2 class="section-title" data-lang="contact-title">Контакты</h2>
        <div class="contact-info">
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <p class="contact-address" data-lang="contact-address">Адрес: г. Москва, ул. Примерная, 123</p>
            </div>
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <p class="contact-phone" data-lang="contact-phone">+7 (999) 123-45-67</p>
            </div>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <p class="contact-email" data-lang="contact-email">info@otyuken-fest.ru</p>
            </div>
        </div>
    </div>
</section>

<!-- Модальное окно регистрации -->
<div id="registration-modal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-header">
            <h2 data-lang="modal-title">Регистрация на фестиваль</h2>
            <p data-lang="modal-welcome">Уважаемые участники Международного этнофестиваля "Отюкен"!</p>
            <p data-lang="modal-description">Мы рады приветствовать вас на сайте I Международного этнофестиваля «Отюкен», который пройдет 7 августа 2025 года в Монголии в сомоне Сэргэлэн аймака Туве.</p>
            <p data-lang="modal-instruction">Заполните, пожалуйста, регистрационную форму. После заполнения данных формы необходимо нажать зарегистрироваться</p>
        </div>
        <form id="extended-registration-form" class="extended-registration-form modal-checkboxes">
            <div class="form-group">
                <input type="text" id="fullname" name="fullname" required placeholder="Ф.И.О. *" data-lang="form-fullname-placeholder">
            </div>
            <div class="form-group">
                <input type="text" id="organization" name="organization" placeholder="Организация или название ансамбля" data-lang="form-organization-placeholder">
            </div>
            <div class="form-group">
                <select id="country" name="country" required>
                    <option value="" disabled selected hidden data-lang="form-country-placeholder">Страна *</option>
                    <option value="RU">Россия</option>
                    <option value="MN">Монголия</option>
                    <option value="TR">Турция</option>
                    <option value="KZ">Казахстан</option>
                    <option value="KG">Кыргызстан</option>
                    <option value="UZ">Узбекистан</option>
                    <option value="TJ">Таджикистан</option>
                    <option value="TM">Туркменистан</option>
                    <option value="AZ">Азербайджан</option>
                    <option value="AM">Армения</option>
                    <option value="GE">Грузия</option>
                </select>
            </div>
            <div class="form-group">
                <input type="text" id="city" name="city" placeholder="Город, посёлок, село" data-lang="form-city-placeholder">
            </div>
            <div class="form-group">
                <div class="events-label" data-lang="form-events">Выберите одно или несколько мероприятий для участия</div>
                <div class="events-grid">
                    <div class="event-option">
                        <input type="checkbox" id="event1" name="events" value="event1">
                        <label for="event1" data-lang="form-event1-label">Народные песни и танцы</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event2" name="events" value="event2">
                        <label for="event2" data-lang="form-event2-label">Национальные костюмы</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event3" name="events" value="event3">
                        <label for="event3" data-lang="form-event3-label">Настольные игры</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event4" name="events" value="event4">
                        <label for="event4" data-lang="form-event4-label">Национальные блюда</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event5" name="events" value="event5">
                        <label for="event5" data-lang="form-event5-label">Конная стрельба из лука</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event6" name="events" value="event6">
                        <label for="event6" data-lang="form-event6-label">Исторический конный парад</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event7" name="events" value="event7">
                        <label for="event7" data-lang="form-event7-label">Монгольская борьба</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event8" name="events" value="event8">
                        <label for="event8" data-lang="form-event8-label">Борьба на поясах «Куреш»</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event9" name="events" value="event9">
                        <label for="event9" data-lang="form-event9-label">Якутская борьба «Хапсаҕай»</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event10" name="events" value="event10">
                        <label for="event10" data-lang="form-event10-label">Мас-рестлинг</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event11" name="events" value="event11">
                        <label for="event11" data-lang="form-event11-label">Урианхайская стрельба</label>
                    </div>
                    <div class="event-option">
                        <input type="checkbox" id="event12" name="events" value="event12">
                        <label for="event12" data-lang="form-event12-label">Перенос 130 кг камня</label>
                    </div>
                </div>
            </div>  
            <div class="form-group">
                <div class="event-option">
                    <input type="checkbox" id="spectator" name="spectator" value="true">
                    <label for="spectator" data-lang="form-spectator-label">Буду участвовать в фестивале как зритель</label>
                </div>
            </div>
            <div class="form-group">
                <input type="email" id="email" name="email" required placeholder="Email *" data-lang="form-email-placeholder">
            </div>
            <button type="submit" class="btn btn-primary" data-lang="register">Зарегистрироваться</button>
        </form>
    </div>
</div>
@endsection