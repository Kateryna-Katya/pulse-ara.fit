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
            <span class="section-tag text-mustard">Risk Disclosure</span>
            
            <h1 class="legal-title">
                Отказ от ответственности<br>(Дисклеймер)
            </h1>

            <div class="legal-content">
                
                <div class="legal-block">
                    <p>
                        <strong class="text-mustard">Общая информация:</strong> Все материалы, статьи и сведения,
                        опубликованные на сайте <strong><?= $domainTitle ?></strong>, носят исключительно
                        информационно-ознакомительный характер. Они не являются и не должны
                        рассматриваться как персональная инвестиционная рекомендация,
                        профессиональный юридический или финансовый совет, публичная оферта или призыв к совершению
                        каких-либо финансовых операций.
                    </p>
                </div>

                <div class="legal-block">
                    <p>
                        <strong class="text-mustard">Отсутствие гарантий:</strong> Команда <strong><?= $domainTitle ?></strong> не дает никаких гарантий
                        относительно точности, полноты или актуальности представленной в блоге
                        информации. Любые упоминания потенциального карьерного роста, пассивного дохода или прошлых
                        результатов наших клиентов не гарантируют аналогичных результатов в будущем.
                        Индивидуальные итоги вашей деятельности зависят от множества факторов и могут существенно
                        отличаться от приведенных примеров.
                    </p>
                </div>

                <div class="legal-block">
                    <p>
                        <strong class="text-mustard">Ограничение ответственности:</strong> Администрация сайта <strong><?= $fullDomain ?></strong>,
                        его владельцы и аффилированные лица не несут ответственности за
                        любые прямые или косвенные убытки, решения или действия,
                        предпринятые вами на основе информации с этого ресурса. Вся
                        ответственность за использование методологий и возможные последствия
                        лежит исключительно на пользователе. Контент платформы <strong><?= $domainTitle ?></strong> собирается из
                        источников, которые считаются надежными и общедоступными.
                    </p>
                </div>

                <div class="legal-block warning-box">
                    <div class="warning-header">
                        <i data-lucide="alert-triangle"></i>
                        <h3>Предупреждение о рисках</h3>
                    </div>
                    <p>
                        Любая деятельность, направленная на изменение финансового статуса или инвестиции в новые проекты, сопряжена с определенным уровнем риска. Перед принятием любых важных решений мы настоятельно рекомендуем провести собственное исследование и проконсультироваться с квалифицированным независимым специалистом в соответствующей области.
                    </p>
                </div>

                <div class="legal-block">
                    <p>
                        <strong class="text-mustard">Подтверждение пользователя:</strong> Продолжая использовать
                        сайт <strong><?= $domainTitle ?></strong>, вы подтверждаете, что вам исполнилось 18 лет, вы
                        действуете по собственной воле, полностью осознаете и принимаете все
                        упомянутые риски и условия данного отказа от ответственности.
                    </p>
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