<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Архитекторы цифрового интеллекта</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="stylesheet" href="style.css">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23E6B325'/%3E%3Cpath d='M30 50h40M50 30v40' stroke='%23111' stroke-width='12' stroke-linecap='round'/%3E%3Ccircle cx='50' cy='50' r='12' fill='%23111'/%3E%3C/svg%3E">
</head>
<body class="page-body">

    <header class="header">
        <div class="container header__container">
            <a href="./#home" class="header__logo">
                <?= $domainTitle ?>
            </a>

            <nav class="header__nav">
                <ul class="header__list">
                    <li class="header__item"><a href="./#home" class="header__link">Главная</a></li>
                    <li class="header__item"><a href="./#solutions" class="header__link">Решения</a></li>
                    <li class="header__item"><a href="./#blog" class="header__link">Блог</a></li>
                    <li class="header__item"><a href="./#technology" class="header__link">Технологии</a></li>
                    <li class="header__item"><a href="./#cases" class="header__link">Кейсы</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--outline">Связаться</a>
                <button class="header__burger" aria-label="Menu">
                    <i data-lucide="menu"></i>
                </button>
            </div>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages section-black">
        <div class="container">
            <span class="section-tag text-mustard">Legal Documents</span>
            <h1 class="legal-title">Политика использования<br>файлов cookie</h1>

            <div class="legal-content">
                <p class="lead-text text-gray">
                    Добро пожаловать на <strong><?= $domainTitle ?></strong>! Чтобы улучшить ваш опыт
                    взаимодействия с нашим сайтом, обеспечить его корректную работу и
                    анализировать активность пользователей, мы используем файлы cookie и
                    схожие технологии.
                </p>

                <div class="legal-block">
                    <h2>Что такое файлы cookie?</h2>
                    <p>
                        Файл cookie — это небольшой фрагмент данных (текстовый файл),
                        который веб-сайт сохраняет на вашем устройстве (компьютере, планшете
                        или смартфоне), когда вы его посещаете. Это позволяет платформе 
                        <strong><?= $domainTitle ?></strong> "помнить" ваши действия и предпочтения 
                        (например, логин, язык, настройки региона Италия и другие параметры) 
                        в течение определенного времени.
                    </p>
                </div>

                <div class="legal-block">
                    <h2>Какие типы файлов cookie мы используем?</h2>
                    <p>
                        Мы классифицируем файлы cookie, используемые на сайте <strong><?= $fullDomain ?></strong>, по
                        следующим категориям:
                    </p>
                    <ul class="legal-list">
                        <li>
                            <strong class="text-mustard">Строго необходимые:</strong> Критически важны для функционирования. Позволяют перемещаться по страницам <strong><?= $domainTitle ?></strong>.
                        </li>
                        <li>
                            <strong class="text-mustard">Аналитические:</strong> Сбор анонимной информации о том, как посетители используют наш сайт.
                        </li>
                        <li>
                            <strong class="text-mustard">Функциональные:</strong> Позволяют запоминать ваш выбор для персонализированного опыта в рамках IT-обучения.
                        </li>
                        <li>
                            <strong class="text-mustard">Маркетинговые:</strong> Используются для доставки объявлений, соответствующих вашим интересам.
                        </li>
                    </ul>
                </div>

                <div class="legal-block">
                    <h2>Зачем мы используем файлы cookie?</h2>
                    <ul class="legal-list">
                        <li>Обеспечение стабильной и безопасной работы платформы.</li>
                        <li>Анализ пользовательского поведения для оптимизации курсов.</li>
                        <li>Персонализация контента для пользователей в Европе.</li>
                        <li>Предоставление релевантных маркетинговых материалов.</li>
                    </ul>
                </div>

                <div class="legal-block">
                    <h2>Ваш выбор и управление</h2>
                    <p>
                        Вы имеете полный контроль над файлами cookie. Вы можете в любой
                        момент изменить свои настройки в браузере. Однако, обратите
                        внимание: отключение строго необходимых cookie может привести к
                        некорректной работе некоторых функций.
                    </p>
                </div>

                <div class="legal-block">
                    <h2>Файлы cookie третьих сторон</h2>
                    <p>
                        На некоторых страницах мы используем внешние сервисы, такие как Google Analytics или библиотеки визуализации (например, Three.js). Мы рекомендуем ознакомиться с их политиками конфиденциальности.
                    </p>
                </div>

                <div class="contact-info-block">
                    <h2>Контактная информация</h2>
                    <p>
                        Если у вас возникли вопросы касательно политики на <strong><?= $domainTitle ?></strong>, свяжитесь с нами:
                    </p>
                    <ul class="contact-data-list">
                        <li>
                            <i data-lucide="mail"></i>
                            <strong>Email:</strong> 
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="phone"></i>
                            <strong>Телефон:</strong> 
                            <a href="tel:+390697637824">+39 06 9763 7824</a>
                        </li>
                        <li>
                            <i data-lucide="map-pin"></i>
                            <strong>Адрес:</strong> 
                            <span>Via Vittorio Veneto, 112, 00187 Roma RM, Italy</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer section-mustard">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#home" class="footer__logo"><?= $domainTitle ?></a>
                    <p class="footer__desc">
                        Передовая цифровая инфраструктура для вашего бизнеса. 
                        Разрабатываем AI-ассистентов, которые меняют правила игры.
                    </p>
                </div>

                <div class="footer__col">
                    <h3 class="footer__title">Навигация</h3>
                    <ul class="footer__links">
                        <li><a href="./#home">Главная</a></li>
                        <li><a href="./#solutions">Решения</a></li>
                        <li><a href="./#blog">Блог</a></li>
                        <li><a href="./#contact">Контакты</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h3 class="footer__title">Правовая информация</h3>
                    <ul class="footer__links">
                        <li><a href="./privacy.php">Privacy Policy</a></li>
                        <li><a href="./cookies.php">Cookie Policy</a></li>
                        <li><a href="./terms.php">Terms of Service</a></li>
                        <li><a href="./return.php">Return Policy</a></li>
                        <li><a href="./disclaimer.php">Disclaimer</a></li>
                        <li><a href="./contact.php">Contact Us</a></li>
                        <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h3 class="footer__title">Контакты</h3>
                    <ul class="footer__contacts">
                        <li>
                            <i data-lucide="map-pin"></i>
                            <span>Via Vittorio Veneto, 112, 00187 Roma RM, Italy</span>
                        </li>
                        <li>
                            <i data-lucide="phone"></i>
                            <a href="tel:+390697637824">+39 06 9763 7824</a>
                        </li>
                        <li>
                            <i data-lucide="mail"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; 2025 <?= $domainTitle ?>. Все права защищены.</p>
            </div>
        </div>
    </footer>
    <div class="cookie-popup" id="cookiePopup">
        <div class="cookie-content">
            <p>
                Мы используем cookies для улучшения работы сайта. 
                Продолжая, вы соглашаетесь с <a href="./personal-data-policy.php">Политикой конфиденциальности</a>.
            </p>
            <button id="acceptCookies" class="btn btn--small">Принять</button>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
    
    <script src="https://unpkg.com/lucide@latest"></script>

    <script src="script.js"></script>
</body>
</html>