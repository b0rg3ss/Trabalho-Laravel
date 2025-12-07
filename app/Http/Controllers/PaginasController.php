<?php

namespace App\Http\Controllers;

class PaginasController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function contato()
    {
        return "Página Contato";
    }
}
