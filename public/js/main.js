(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.navbar').addClass('sticky-top shadow-sm');
        } else {
            $('.navbar').removeClass('sticky-top shadow-sm');
        }
    });
    
    // Dropdown on mouse hover
    const $dropdown = $(".dropdown");
    const $dropdownToggle = $(".dropdown-toggle");
    const $dropdownMenu = $(".dropdown-menu");
    const showClass = "show";
    
    $(window).on("load resize", function() {
        if (this.matchMedia("(min-width: 992px)").matches) {
            $dropdown.hover(
            function() {
                const $this = $(this);
                $this.addClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "true");
                $this.find($dropdownMenu).addClass(showClass);
            },
            function() {
                const $this = $(this);
                $this.removeClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "false");
                $this.find($dropdownMenu).removeClass(showClass);
            }
            );
        } else {
            $dropdown.off("mouseenter mouseleave");
        }
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1500,
        dots: true,
        loop: true,
        center: true,
        responsive: {
            0:{
                items:1
            },
            576:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:3
            }
        }
    });


    // Vendor carousel
    $('.vendor-carousel').owlCarousel({
        loop: true,
        margin: 45,
        dots: false,
        loop: true,
        autoplay: true,
        smartSpeed: 1000,
        responsive: {
            0:{
                items:2
            },
            576:{
                items:4
            },
            768:{
                items:6
            },
            992:{
                items:8
            }
        }
    });
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. База данных ваших зданий
        const mapData = {
                "building-1": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            },

            "building-D": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            },

            "building-7": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            },
            "building-С": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            },
            "building-5": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            }
            ,
            "building-2": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            }
            ,
            "building-3": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            }
            ,
            "building-4": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            }
            ,
            "building-1": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            }
            ,
            "building-6": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            }
            ,
            "building-8": {
                title: "Название этого корпуса",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            },
                        "building-k": {
                title: "Корпус K",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            },
            "building-p": {
                title: "Корпус P",
                description: "Здесь будет описание этого здания...",
                hours: "Пн-Пт: 9:00 - 18:00"
            }
        };

        // 2. Находим все элементы на странице
        const zones = document.querySelectorAll('.interactive-zone');
        const titleEl = document.getElementById('info-title');
        const descEl = document.getElementById('info-description');
        const detailsDiv = document.getElementById('info-details');
        const hoursEl = document.getElementById('info-hours');

        // 3. Проверяем, есть ли карта на текущей странице (чтобы скрипт не выдавал ошибок на других страницах)
        if (zones.length > 0) {
            
            // 4. Добавляем обработчик клика на каждое здание
            zones.forEach(zone => {
                zone.addEventListener('click', function() {
                    
                    // Убираем класс 'active' у всех зданий
                    zones.forEach(z => z.classList.remove('active'));
                    
                    // Добавляем класс 'active' тому зданию, на которое кликнули
                    this.classList.add('active');

                    // Получаем ID здания и ищем его в нашей "базе данных"
                    const buildingId = this.id;
                    const data = mapData[buildingId];

                    if (data) 
                        {
                        // Находим нашу новую обертку
                        const contentWrapper = document.getElementById('info-content-wrapper');

                        if (contentWrapper) {
                            // 1. Старая карточка уезжает влево (запускаем анимацию исчезновения)
                            contentWrapper.classList.add('slide-out-left');

                            // 2. Ждем ровно 0.3 секунды (300 мс), пока она исчезнет
                            setTimeout(() => {
                                
                                // 3. Меняем текст, пока блок невидимый
                                if(titleEl) titleEl.innerText = data.title;
                                if(descEl) descEl.innerText = data.description;
                                if(hoursEl) hoursEl.innerText = data.hours;
                                if(detailsDiv) detailsDiv.style.display = 'block'; 

                                // 4. Мгновенно переносим блок направо (готовим к появлению)
                                contentWrapper.classList.remove('slide-out-left');
                                contentWrapper.classList.add('slide-prepare-right');

                                // 5. Трюк браузера: заставляем его применить перемещение прямо сейчас
                                void contentWrapper.offsetWidth;

                                // 6. Запускаем появление (блок выезжает справа налево в нормальное состояние)
                                contentWrapper.classList.remove('slide-prepare-right');
                                
                            }, 300); // 300 мс = 0.3 сек, как на скриншоте
                        }
                    }
                });
            });
        }
    });
})(jQuery);


