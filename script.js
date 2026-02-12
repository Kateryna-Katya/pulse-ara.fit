document.addEventListener('DOMContentLoaded', () => {
    console.log('System initialized...');

    /* ================= 1. INIT LIBRARIES ================= */
    
    // Инициализация иконок
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Инициализация GSAP
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    } else {
        console.error('GSAP or ScrollTrigger not loaded!');
        return; // Останавливаем скрипт, если нет библиотек
    }

    // Инициализация Lenis (Плавный скролл)
    if (typeof Lenis !== 'undefined') {
        const lenis = new Lenis({
            duration: 1.2,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            smoothWheel: true,
        });

        // Связка Lenis + GSAP ScrollTrigger
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);
        console.log('Smooth scroll active');
    } else {
        console.warn('Lenis library not found. Smooth scroll disabled.');
    }

    /* ================= 2. HEADER & MENU ================= */
    const header = document.querySelector('.header');
    const burger = document.querySelector('.header__burger');
    const nav = document.querySelector('.header__nav');
    
    // Смена фона хедера при скролле
    window.addEventListener('scroll', () => {
        if (header) {
            if (window.scrollY > 50) header.classList.add('scrolled');
            else header.classList.remove('scrolled');
        }
    });

    // Мобильное меню
    if (burger && nav) {
        let isMenuOpen = false;
        
        burger.addEventListener('click', () => {
            isMenuOpen = !isMenuOpen;
            nav.classList.toggle('is-active');
            
            // Меняем иконку
            burger.innerHTML = isMenuOpen ? '<i data-lucide="x"></i>' : '<i data-lucide="menu"></i>';
            if (typeof lucide !== 'undefined') lucide.createIcons();

            // Анимация пунктов меню
            if (isMenuOpen) {
                gsap.fromTo('.header__link', 
                    { y: 50, opacity: 0 },
                    { y: 0, opacity: 1, duration: 0.5, stagger: 0.1, delay: 0.2 }
                );
            }
        });

        // Закрытие меню при клике на ссылку (только на мобильных)
        document.querySelectorAll('.header__link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    isMenuOpen = false;
                    nav.classList.remove('is-active');
                    burger.innerHTML = '<i data-lucide="menu"></i>';
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        });
    }

    /* ================= 3. HERO ANIMATION (CHAT) ================= */
    const heroText = document.querySelector('.hero__text');
    const chatInterface = document.querySelector('.chat-interface');
    
    if (heroText && chatInterface) {
        const chatTimeline = gsap.timeline({ delay: 0.5 });

        // Анимация текста
        chatTimeline.from('.hero__text > *', {
            y: 30, opacity: 0, duration: 0.8, stagger: 0.2, ease: 'power3.out'
        });

        // Появление чата
        chatTimeline.from(chatInterface, {
            scale: 0.9, opacity: 0, duration: 1, ease: 'back.out(1.7)'
        }, "-=0.5");

        // 1. Сообщение юзера
        chatTimeline.to('.message--user', {
            opacity: 1, y: 0, duration: 0.5, ease: 'power2.out'
        });

        // 2. Индикатор набора (loading)
        chatTimeline.to('.message.loading', {
            opacity: 1, y: 0, duration: 0.3
        }, "+=0.3");

        // 3. Бот печатает -> текст
        chatTimeline.add(() => {
            const botMsg = document.querySelector('.message.loading');
            if (botMsg) {
                botMsg.classList.remove('loading');
                botMsg.innerHTML = '<p>Здравствуйте! Мы создаем <strong>инновационные технологии</strong>. Подключение за 2 минуты.</p>';
                gsap.from(botMsg, { height: 'auto', duration: 0.3 });
            }
        }, "+=1.5");

        // 4. Второй ответ юзера
        chatTimeline.add(() => {
            const chatContainer = document.getElementById('chat-timeline');
            if (chatContainer) {
                const newMsg = document.createElement('div');
                newMsg.className = 'message message--user';
                newMsg.innerHTML = '<p>Звучит круто! Как начать?</p>';
                newMsg.style.opacity = '0';
                newMsg.style.transform = 'translateY(20px)';
                
                chatContainer.appendChild(newMsg);
                gsap.to(newMsg, { opacity: 1, y: 0, duration: 0.5, ease: 'power2.out' });
            }
        }, "+=1");
    }

    /* ================= 4. TECHNOLOGY TIMELINE ================= */
    const timelineSection = document.querySelector('.timeline');
    const timelineProgress = document.querySelector('.timeline-progress');
    
    if (timelineSection && timelineProgress) {
        // Линия растет при скролле
        gsap.to(timelineProgress, {
            height: '100%',
            ease: 'none',
            scrollTrigger: {
                trigger: timelineSection,
                start: 'top 60%',
                end: 'bottom 80%',
                scrub: 1
            }
        });

        // Карточки вылетают с боков
        document.querySelectorAll('.timeline-item').forEach((item, index) => {
            const xVal = index % 2 === 0 ? -100 : 100;
            gsap.fromTo(item, 
                { opacity: 0, x: xVal },
                {
                    opacity: 1, x: 0, duration: 0.8, ease: 'power3.out',
                    scrollTrigger: {
                        trigger: item,
                        start: 'top 85%',
                        toggleActions: 'play none none reverse'
                    }
                }
            );
        });
    }

    /* ================= 5. GENERAL ANIMATIONS (BLOG, CASES) ================= */
    
    // Преимущества
    if (document.querySelector('.advantages')) {
        gsap.from('.adv-card', {
            scrollTrigger: { trigger: '.advantages__grid', start: 'top 85%' },
            y: 60, opacity: 0, duration: 0.6, stagger: 0.15, ease: 'power2.out'
        });
    }

    // Блог
    if (document.querySelector('.blog__grid')) {
        gsap.from('.blog-card', {
            scrollTrigger: { trigger: '.blog__grid', start: 'top 85%' },
            y: 40, opacity: 0, duration: 0.8, stagger: 0.2, ease: 'power2.out'
        });
    }

    // Кейсы (Parallax)
    document.querySelectorAll('.case-item').forEach((item) => {
        gsap.from(item, {
            scrollTrigger: { trigger: item, start: 'top 80%' },
            opacity: 0, y: 50, duration: 0.8, ease: 'power2.out'
        });

        const visual = item.querySelector('.case-item__visual');
        if (visual) {
            gsap.to(visual, {
                y: -50, ease: 'none',
                scrollTrigger: { 
                    trigger: item, 
                    start: 'top bottom', 
                    end: 'bottom top', 
                    scrub: 1 
                }
            });
        }
    });

    /* ================= 6. CONTACT FORM LOGIC (FIXED) ================= */
    const form = document.getElementById('contactForm');
    
    if (form) {
        const phoneInput = document.getElementById('phone');
        const captchaInput = document.getElementById('captcha');
        const captchaMath = document.getElementById('captchaMath');
        const successMsg = document.getElementById('successMessage');
        const phoneError = document.getElementById('phoneError');
        const captchaError = document.getElementById('captchaError');

        // Генерация математической капчи
        let num1 = Math.floor(Math.random() * 10) + 1;
        let num2 = Math.floor(Math.random() * 10) + 1;
        
        if (captchaMath) {
            captchaMath.textContent = `${num1} + ${num2}`;
        }

        // Валидация телефона (только цифры и +)
        if (phoneInput) {
            phoneInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9+\s]/g, '');
                // Скрываем ошибку при вводе
                if (phoneError) phoneError.style.display = 'none';
            });
        }

        // Обработка отправки
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            let isValid = true;
            
            // Проверка телефона (минимум 9 символов)
            if (!phoneInput || phoneInput.value.length < 9) {
                if (phoneError) phoneError.style.display = 'block';
                if (phoneInput) phoneInput.style.borderColor = '#ff5f56';
                isValid = false;
            } else {
                if (phoneError) phoneError.style.display = 'none';
                if (phoneInput) phoneInput.style.borderColor = '#333';
            }

            // Проверка капчи
            if (!captchaInput || parseInt(captchaInput.value) !== (num1 + num2)) {
                if (captchaError) captchaError.style.display = 'block';
                if (captchaInput) captchaInput.style.borderColor = '#ff5f56';
                isValid = false;
            } else {
                if (captchaError) captchaError.style.display = 'none';
                if (captchaInput) captchaInput.style.borderColor = '#333';
            }

            // Если всё верно -> Отправляем
            if (isValid) {
                const btn = form.querySelector('.btn--submit');
                const btnText = btn.querySelector('.btn-text') || btn;
                const originalText = btnText.textContent;

                // Блокируем кнопку
                if (btn) btn.disabled = true;
                btnText.textContent = 'Отправка...';

                // Имитация AJAX
                setTimeout(() => {
                    form.reset();
                    if (successMsg) successMsg.classList.add('active');
                    
                    if (btn) btn.disabled = false;
                    btnText.textContent = originalText;

                    // Обновляем капчу
                    num1 = Math.floor(Math.random() * 10) + 1;
                    num2 = Math.floor(Math.random() * 10) + 1;
                    if (captchaMath) captchaMath.textContent = `${num1} + ${num2}`;
                    
                    console.log('Form submitted successfully');
                }, 1500);
            }
        });
    }

    /* ================= 7. COOKIE POPUP ================= */
    const cookiePopup = document.getElementById('cookiePopup');
    
    // Проверка localStorage
    if (cookiePopup && !localStorage.getItem('cookiesAccepted')) {
        setTimeout(() => {
            cookiePopup.classList.add('show');
        }, 2000);

        const acceptBtn = document.getElementById('acceptCookies');
        if (acceptBtn) {
            acceptBtn.addEventListener('click', () => {
                localStorage.setItem('cookiesAccepted', 'true');
                cookiePopup.classList.remove('show');
            });
        }
    }
});