@extends('layouts.app')

@section('title', 'Подробности корпуса')

@section('content')
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title position-relative pb-3 mb-4">
            <h5 class="fw-bold text-primary text-uppercase">Заготовка страницы</h5>
            <h1 class="mb-0">Подробная информация о корпусе</h1>
        </div>

        <div class="bg-white rounded shadow p-5">
            <p class="mb-3"><strong>ID корпуса:</strong> {{ $building }}</p>
            <p class="mb-0">
                Это временная страница-заглушка. Здесь позже можно разместить историю корпуса, фото, факты и навигацию.
            </p>
        </div>
    </div>
</div>
@endsection
