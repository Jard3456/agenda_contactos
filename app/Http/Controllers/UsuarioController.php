<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::all();

        return view(
            'usuarios.index',
            compact('usuarios')
        );
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);

        $roles = Rol::all();

        return view(
            'usuarios.edit',
            compact(
                'usuario',
                'roles'
            )
        );
    }

    public function update(
        Request $request,
        $id
    )
    {
        $usuario =
            User::findOrFail($id);

        $usuario->update([
            'rol_id' =>
                $request->rol_id
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Rol actualizado'
            );
    }
    public function toggle($id)
{
    $usuario =
        User::findOrFail($id);

    $usuario->activo =
        !$usuario->activo;

    $usuario->save();

    return redirect()
        ->route(
            'usuarios.index'
        )
        ->with(
            'success',
            'Estado actualizado'
        );
}
}