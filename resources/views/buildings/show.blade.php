@extends('layouts.app')
@section ('title', 'LETI')
@section ('content')

    <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
        <div class="row py-5">
            <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                <h1 class="display-4 text-white animated zoomIn">Старое здание Училища</h1>
                <a href="{{ url('/') }}" class="h5 text-white">Главная</a>
                <i class="far fa-circle text-white px-2"></i>
                <a href="#" class="h5 text-white">Корпуса</a>
            </div>
        </div>
    </div>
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
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                
                <div class="col-lg-5">
                    <div class="section-title position-relative pb-3 mb-4">
                        <h2 class="mb-0">{{ $building['title'] }}</h2>
                    </div>
                    
                    <div class="mb-4 text-muted fs-5">
                        {!! $building['description'] !!}
                    </div>
                    
                    <a href="{{ url('/') }}" class="btn btn-primary py-3 px-5 mt-3 wow zoomIn" data-wow-delay="0.2s">Вернуться к карте</a>
                </div>

                <div class="col-lg-7">
                    <div class="row g-4" id="gallery-container">
                        @foreach($building['images'] as $index => $image)
                            <div class="col-md-6 wow slideInUp gallery-item" data-wow-delay="{{ $index % 2 == 0 ? '0.1s' : '0.3s' }}">
                                <div class="blog-item bg-light rounded overflow-hidden shadow-sm">
                                    <div class="blog-img position-relative overflow-hidden">
                                        <img class="img-fluid w-100" src="{{ asset($image) }}" alt="Фото" style="object-fit: cover; height: 250px;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                    </div>
                    
                    <div class="row mt-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="col-12 text-center">
                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-lg justify-content-center m-0" id="gallery-pagination">
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endsection