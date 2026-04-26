<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function show($id)
    {
        // Ищем здание по slug (например, 'building-0') в базе данных
        $building = \App\Models\Building::where('slug', $id)->firstOrFail();

        // Передаем данные в наш ЕДИНСТВЕННЫЙ шаблон
        return view('buildings.show', compact('building'));
    }
}
