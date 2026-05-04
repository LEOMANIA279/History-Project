@extends('layouts.app')
@section ('title', 'LETI')
@section ('content')


    <!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3" placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->


    <!-- Service Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">НАШИ ПРОГРАММЫ ОБУЧЕНИЯ</h5>
                <h1 class="mb-0">Подготовка кадров высшей квалификации в ЛЭТИ</h1>
            </div>
            <div class="row g-5">
                <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon">
                            <i class="fa fa-shield-alt text-white"></i>
                        </div>
                        <h4 class="mb-3">Бакалавриат и специалитет</h4>
                        <p class="m-0">Фундаментальная подготовка по электронике, IT, радиотехнике и приборостроению. Срок обучения: 4–5 лет</p>
                        
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.6s">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon">
                            <i class="fa fa-chart-pie text-white"></i>
                        </div>
                        <h4 class="mb-3">Магистратура</h4>
                        <p class="m-0">Углублённые знания и научно-исследовательская работа. Более 40 программ: от микроэлектроники до искусственного интеллекта</p>
                        
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.9s">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon">
                            <i class="fa fa-code text-white"></i>
                        </div>
                        <h4 class="mb-3">Аспирантура и докторантура</h4>
                        <p class="m-0">Подготовка кадров высшей квалификации. Защита кандидатских и докторских диссертаций по техническим наукам</p>
                        <a class="btn btn-lg btn-primary rounded" href="">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
               
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Testimonial Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">ОТЗЫВЫ И ЦИТАТЫ</h5>
                <h1 class="mb-0">Что говорили основатели и первые преподаватели ЛЭТИ</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.6s">
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-1.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Александр Степанович Попов</h4>
                           
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                        Считается одним из пионеров в изобретении радиоприёмника. В 1895 году он продемонстрировал устройство для беспроводного обнаружения молний, заложив основу для технологии радио.
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-2.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Михаил Александрович Бонч-Бруевич</h4>
                           
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                       Специалист в области радиотехники и разработки вакуумных ламп. Построил одну из самых мощных радиостанций в мире в Москве и занимал должность заведующего кафедрой радиотехники в ЛЭТИ.
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-3.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Анатолий Шалыто</h4>
                
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                       Известен своими работами в области программирования на основе автоматов. Разработал методы и инструменты для программирования реактивных систем.
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="img/testimonial-4.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Жорес Алфёров</h4>

                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                     Физик и учёный, лауреат Нобелевской премии по физике 2000 года за разработку полупроводниковых гетероструктур для оптоэлектроники.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    
@endsection