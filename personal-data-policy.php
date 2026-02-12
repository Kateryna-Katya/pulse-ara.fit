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
            <span class="section-tag text-mustard">Privacy & Security // 03</span>
            
            <h1 class="legal-title">Политика касаемо обработки<br>персональных данных</h1>

            <div class="legal-content">
                
                <div class="legal-block">
                    <h2>1. Общие положения</h2>
                    <p>
                        Настоящая политика обработки персональных данных (далее —
                        «Политика») определяет порядок и условия обработки персональных
                        данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                        устанавливает меры по обеспечению безопасности этих данных.
                    </p>
                    <p>
                        1.1. Важнейшей целью и условием осуществления своей деятельности
                        Оператор считает соблюдение прав и свобод человека и гражданина при
                        обработке его персональных данных, в том числе защиты прав на
                        неприкосновенность частной жизни, личную и семейную тайну.
                    </p>
                    <p>
                        1.2. Настоящая Политика применяется ко всей информации, которую
                        Оператор может получить о посетителях (далее — «Пользователи»)
                        веб-сайта <strong><?= $fullDomain ?></strong>.
                    </p>
                </div>

                <div class="legal-block">
                    <h2>2. Основные понятия</h2>
                    <ul class="legal-list">
                        <li>
                            <strong class="text-mustard">Веб-сайт</strong> — совокупность графических и
                            информационных материалов <strong><?= $fullDomain ?></strong>.
                        </li>
                        <li>
                            <strong class="text-mustard">Пользователь</strong> — любой посетитель веб-сайта.
                        </li>
                        <li>
                            <strong class="text-mustard">Персональные данные</strong> — любая информация,
                            относящаяся прямо или косвенно к Пользователю.
                        </li>
                        <li>
                            <strong class="text-mustard">Обработка данных</strong> — любое действие, совершаемое с данными (сбор, запись, хранение).
                        </li>
                    </ul>
                </div>

                <div class="legal-block">
                    <h2>3. Данные, которые мы обрабатываем</h2>
                    <div class="data-grid">
                        <div class="data-item">
                            <div class="data-icon">
                                <i data-lucide="shield"></i>
                            </div>
                            <div class="data-text">
                                <strong>Личные данные:</strong>
                                <span>ФИО, Email, номер телефона.</span>
                            </div>
                        </div>
                        <div class="data-item">
                            <div class="data-icon">
                                <i data-lucide="cookie"></i>
                            </div>
                            <div class="data-text">
                                <strong>Технические данные:</strong>
                                <span>Cookies, IP-адрес, данные браузера.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="legal-block">
                    <h2>4. Цели обработки данных</h2>
                    <ul class="legal-list">
                        <li>Идентификация Пользователя для доступа к платформе.</li>
                        <li>Установление обратной связи и обработка заявок.</li>
                        <li>Исполнение договоров на обучение.</li>
                        <li>Улучшение качества работы IT-школы.</li>
                    </ul>
                </div>

                <div class="legal-block">
                    <h2>5. Правовые основания</h2>
                    <p>
                        Оператор обрабатывает данные только при наличии добровольного согласия или если сохранение файлов «cookie» разрешено в настройках вашего браузера.
                    </p>
                </div>

                <div class="contact-info-block">
                    <h2>6. Вопросы и отзывы</h2>
                    <p>Если у вас возникли вопросы, вы можете направить письмо на адрес:</p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="contact-link">hello@<?= $fullDomain ?></a>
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