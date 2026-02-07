<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Lógica: Aquí podríamos buscar datos de la BD, pero por ahora solo retornamos la vista
        return view('home');
    }
}