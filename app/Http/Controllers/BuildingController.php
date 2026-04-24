<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BuildingController extends Controller
{
    // Наша "база данных" корпусов
    private $buildings = [
        'building-0' => [
            'title' => 'Старое здание Училища',
            'description' => '<p>Именно здесь в 1886 году было открыто Техническое училище...</p><p>В 1903 году вуз переехал...</p>',
            'images' => [
                'img/blog-1.jpg',
                'img/blog-2.jpg',
                'img/blog-3.jpg',
                'img/blog-1.jpg',
                'img/blog-1.jpg',
                'img/blog-1.jpg'
            ]
        ],'building-1' => [
            'title' => 'Старое здание Училища',
            'description' => '<p>Именно здесь в 1886 году было открыто Техническое училище...</p><p>В 1903 году вуз переехал...</p>',
            'images' => [
                'img/blog-1.jpg',
                'img/blog-2.jpg',
                'img/blog-3.jpg',
                'img/blog-1.jpg',
                'img/blog-1.jpg',
                'img/blog-1.jpg'
            ]
        ],'building-2' => [
            'title' => 'Старое здание Училища',
            'description' => '<p>Именно здесь в 1886 году было открыто Техническое училище...</p><p>В 1903 году вуз переехал...</p>',
            'images' => [
                'img/blog-1.jpg',
                'img/blog-2.jpg',
                'img/blog-3.jpg',
                'img/blog-1.jpg',
                'img/blog-1.jpg',
                'img/blog-1.jpg'
            ]
        ]
    ];

    public function show($id)
    {
        // Проверяем, есть ли такой корпус в нашем массиве
        if (!array_key_exists($id, $this->buildings)) {
            abort(404); // Если кто-то ввел левый URL, выдаем 404
        }

        // Берем данные конкретного здания
        $building = $this->buildings[$id];

        // Передаем данные в наш ЕДИНСТВЕННЫЙ шаблон
        return view('buildings.show', compact('building'));
    }
}
