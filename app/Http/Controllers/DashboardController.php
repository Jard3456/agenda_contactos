<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalContactos = Contacto::where(
            'user_id',
            Auth::id()
        )->count();

        $totalCategorias = Categoria::where(
            'user_id',
            Auth::id()
        )->count();

        $contactosEliminados =
            Contacto::onlyTrashed()
            ->where(
                'user_id',
                Auth::id()
            )
            ->count();

        return view(
            'dashboard',
            compact(
                'totalContactos',
                'totalCategorias',
                'contactosEliminados'
            )
        );
    }
}