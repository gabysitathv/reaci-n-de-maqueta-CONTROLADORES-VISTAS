<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MaquetaController extends Controller
{

    public function mostrar()
    {
        return view('maqueta');
    }
}