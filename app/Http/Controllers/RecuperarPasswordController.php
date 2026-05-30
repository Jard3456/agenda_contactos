<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RecuperarPasswordController extends Controller
{
    public function formulario()
    {
        return view('auth.recuperar');
    }

    public function verificar(
        Request $request
    )
    {
        $request->validate([
            'email' => 'required|email',
            'respuesta_secreta' =>
                'required',
            'password' =>
                'required|min:6|confirmed',
        ]);

        $usuario = User::where(
            'email',
            $request->email
        )->first();

        if (!$usuario) {

            return back()
                ->withErrors([
                    'email' =>
                    'Correo no encontrado'
                ]);
        }

        if (
            strtolower(
                trim(
                    $usuario
                    ->respuesta_secreta
                )
            )
            !==
            strtolower(
                trim(
                    $request
                    ->respuesta_secreta
                )
            )
        ) {

            return back()
                ->withErrors([
                    'respuesta_secreta' =>
                    'Respuesta incorrecta'
                ]);
        }

        $usuario->password =
            Hash::make(
                $request->password
            );

        $usuario->save();

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Contraseña actualizada'
            );
    }
}
