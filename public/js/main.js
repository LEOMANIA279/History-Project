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
                title: "Корпус №1 «Замок на Аптекарском»",
                description: "Главный исторический учебный корпус ЛЭТИ,построенный в псевдоготическом стиле, который студенты и горожане часто называют «Замком на Аптекарском» или «Хогвартсом» за запутанные коридоры и башни.\nЗдание было заложено в 1899 году и начало работу 1 сентября 1903 года (проект архитектора А.Н. Векшинского).\nВ 1920-х годах во внутреннем дворе корпуса была создана Лаборатория техники высоких напряжений имени А.А. Смурова, ставшая на тот момент одной из крупнейших в Европе"
            },

            "building-D": {
                title: "Карточка: Корпус D (Профессорский дом)",
                description: "Исторический жилой дом, построенный одновременно с главным учебным корпусом в начале XX века на Аптекарском острове.\nВ этом доме проживали семьи многих крупных ученых-профессоров института, в том числе первый выборный директор ЛЭТИ, изобретатель радио А.С. Попов",
            },

            "building-7": {
                title: "Корпус №7 Бывший архив МВД",
                description: "Одно из самых интересных с архитектурной точки зрения зданий кампуса, скрывающее свое прошлое секретного государственного хранилища\nКак и 4-й корпус, это здание возвел архитектор Р.Р. Марфельд (1899–1901 гг.). Поскольку здесь планировали разместить Архив МВД, Марфельд использовал свой прошлый опыт работы над знаменитой петербургской тюрьмой «Кресты». Здание имеет крестообразную планировку: в центре находилась главная металлическая лестница, а в боковых крыльях на 4 этажах стояли железные стеллажи. Такая форма была новаторским решением для защиты от пожара — в случае возгорания одно крыло можно было легко изолировать от остальных.",
            },
            "building-С": {
                title: "Корпус С Бывшая электростанция",
                description: "Небольшой исторический корпус, скрывающий интересное индустриальное прошлое. Вход в него осуществляется через Главный корпус (№1).\nЗдание было построено в начале XX века вместе с основным комплексом ЛЭТИ на Аптекарском острове. Изначально здесь располагалась собственная электрическаaя станция мощностью в 450 лошадиных сил, которая была необходима для нужд передового электротехнического вуза.\nСегодня здесь располагаются кафедра физического воспитания и спорта, а также кафедра электротехнологической и преобразовательной техники.",

            },
            "building-5": {
                title: "Корпус №5 Учебно-лабораторный комплекс",
                description: "Выдающийся памятник советского модернизма («кирпичного брутализма»), построенный в 1965—1987 годах.\nЗдание проектировали архитекторы В. Левиаш и Н. Матусевич, определившие его стиль как «неортодоксальный эмоциональный функционализм». Из-за невероятно сложной внутренней структуры и двух спиральных лестниц, ведущих на разные этажи, студенты часто шутят, что в нем легко заблудиться, и тоже прозвали его «Хогвартсом»",

            }
            ,
            "building-2": {
                title: "Корпус №2",
                description: "Один из старейших учебных корпусов, тесно связанный с военными страницами истории университета.\nВ сентябре 1941 года, в первые месяцы Блокады Ленинграда, когда многие студенты ушли добровольцами на фронт, в помещениях первого и второго корпусов разместились моряки Краснознаменного Балтийского флота. Здание было существенно укреплено на случай вражеских бомбежек.\nСейчас здесь кипит жизнь факультетов: находятся деканаты ФРТ и ФКТИ, а также множество профильных кафедр (вычислительной техники, телевидения и видеотехники, информационной безопасности и др.).",

            }
            ,
            "building-3": {
                title: "Корпус №3 Административно-учебный",
                description: "Центр административной и культурной жизни университета.\nЗдание было построено в 1956 году по проекту архитекторов Г.А. Александрова, А.А. Сперанского и И.И. Фомина. Его строительство увеличило площадь института сразу на 40%",
                 
            }
            ,
            "building-4": {
                title: "Корпус №4 Бывший жилой дом МВД",
                description: "Историческое здание из красного кирпича, которое изначально не принадлежало университету, а строилось для Министерства внутренних дел Российской империи.\nЗдание было построено в 1899–1901 годах по проекту Роберта Робертовича Марфельда — архитектора МВД. Задумывалось, что это будет жилой дом для служащих министерства. Чтобы здание гармонировало с соседними постройками, Марфельд изначально спроектировал его в стиле грандиозной «замковой архитектуры», однако в итоге проект был реализован в более скромных размерах. В советское время здание было передано ЛЭТИ.\n Сегодня здесь кипит студенческая жизнь — в корпусе расположены лекционные аудитории (с 4201 по 4409) и студенческая канцелярия."
                 
            },
            "building-6": {
                title: "Карточка: Корпус №6 «Загадочный корпус на Карповке»",
                description: "ореволюционное здание из красного кирпича на улице Профессора Попова, 37Б, ныне вмещающее Военный учебный центр ЛЭТИ.\nЗдание было заложено в 1888 году архитектором А.О. Томишко по инициативе К.К. Грота как Александро-Мариинское училище для слепых детей. На третьем этаже раньше располагалась церковь Марии Магдалины. В 1966 году здание перешло ЛЭТИ для факультета корабельной электрорадиотехники и автоматики",
                 
            }
            ,
            "building-8": {
                title: "Корпус №8",
                description: "Обособленный двухэтажный учебный корпус, скрытый на территории университетского городка.\nОтносится к факультету электротехники и автоматики (ФЭА). Это вотчина двух важных профильных кафедр: систем автоматического управления (САУ) и корабельных систем управления (КСУ). На первом и втором этажах располагаются учебные классы и профильные лаборатории."
            },
            "building-p": {
                title: "Корпус P",
                description: "Небольшой исторический флигель (литера Р) в глубине двора.\nуманитарный островок в техническом вузе — здесь базируется кафедра русского языка.",
                 
            },
            "building-tp": {
                title: "Технопарк СПбГЭТУ «ЛЭТИ»",
                description: "Центр инноваций и современного технологического предпринимательства университета.\nБыл создан в 1991 году и стал одним из первых вузовских технопарков в нашей стране.\nТехнопарк активно работает над передовыми медицинскими технологиями. Например, здесь были созданы уникальные приборы для бесконтактного лечения заболеваний с использованием инфракрасного и терагерцевого диапазона длин волн. Компании-резиденты технопарка (такие как ООО «Фуллерон» и ООО «Метромед») регулярно получают премии за лучшие инновационные продукты.",
                 
            },
            "building-9": {
                title: "«Бункер адмирала» и кафедра акустики",
                description: "Территория бывшей церкви Преображения Господня на Инструментальной улице и примыкающий к ней подземный объект времен Великой Отечественной войны\nВ 1942 году здесь был построен командный пункт командующего Балтийским флотом адмирала В.Ф. Трибуца. Подвал церкви (где находилась кафедра акустики ЛЭТИ) соединили с бункером подземным ходом. Снаружи земляной холм обложили броневыми плитами от разбомбленного линкора «Марат».",
                 
            },
            "building-0": {
                title: "Старое здание Училища",
                description: "Первое здание в истории университета.\nИменно здесь в 1886 году было открыто Техническое училище Почтово-телеграфного ведомства (первое название ЛЭТИ). 31 октября 1897 года именно в стенах этого здания А.С. Попов впервые выступил перед преподавателями и студентами ЭТИ с историческим докладом «О беспроволочной телеграфии». В 1903 году вуз переехал в новые здания на Аптекарском острове.",
                 
            }
        };

        // 2. Находим все элементы на странице
        const zones = document.querySelectorAll('.interactive-zone');
        const titleEl = document.getElementById('info-title');
        const descEl = document.getElementById('info-description');
        const readMoreBtn = document.getElementById('info-read-more');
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
                            
                                const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');

                                if(readMoreBtn) {
                                    const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');                                    readMoreBtn.classList.remove('d-none');
                                }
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

// ==========================================
// Галерея фотографий с пагинацией
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    // Находим элементы галереи на текущей странице
    const galleryItems = document.querySelectorAll('.gallery-item');
    const paginationContainer = document.getElementById('gallery-pagination');

    // ВАЖНО: Если на этой странице нет галереи, скрипт просто остановится 
    // и не будет выдавать ошибок в консоль на других страницах сайта.
    if (galleryItems.length === 0 || !paginationContainer) return;

    // Настройки галереи
    const itemsPerPage = 4; // Сколько фото показывать на одной странице
    
    const totalPages = Math.ceil(galleryItems.length / itemsPerPage);
    let currentPage = 1;

    function showPage(page) {
        if (page < 1 || page > totalPages) return;
        currentPage = page;

        galleryItems.forEach((item, index) => {
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            
            if (index >= start && index < end) {
                // Плавное появление (опционально, убираем классы wowjs если они мешают переключению)
                item.classList.remove('wow', 'slideInUp'); 
                item.style.animationName = 'none';
                
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        renderPagination();
    }

    function renderPagination() {
        paginationContainer.innerHTML = '';

        if (totalPages <= 1) return;

        // Кнопка "Назад"
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<a class="page-link rounded-0" href="#" aria-label="Previous"><span aria-hidden="true"><i class="bi bi-arrow-left"></i></span></a>`;
        prevLi.addEventListener('click', (e) => { e.preventDefault(); showPage(currentPage - 1); });
        paginationContainer.appendChild(prevLi);

        // Кнопки с цифрами
        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement('li');
            li.className = `page-item ${i === currentPage ? 'active' : ''}`;
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.addEventListener('click', (e) => { e.preventDefault(); showPage(i); });
            paginationContainer.appendChild(li);
        }

        // Кнопка "Вперед"
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
        nextLi.innerHTML = `<a class="page-link rounded-0" href="#" aria-label="Next"><span aria-hidden="true"><i class="bi bi-arrow-right"></i></span></a>`;
        nextLi.addEventListener('click', (e) => { e.preventDefault(); showPage(currentPage + 1); });
        paginationContainer.appendChild(nextLi);
    }

    // Запускаем галерею
    showPage(1);
});
