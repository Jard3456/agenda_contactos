<?php

namespace App\Http\Controllers;

class AyudaController extends Controller
{
    public function acercaDe()
    {
        return view('ayuda.acerca');
    }
}