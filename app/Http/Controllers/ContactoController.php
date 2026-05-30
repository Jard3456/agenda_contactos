<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ContactoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $buscar = $request->buscar;

    $contactos = Contacto::where(
        'user_id',
        Auth::id()
    )

    ->when($buscar, function ($query) use ($buscar) {

        $query->where(function ($q) use ($buscar) {

            $q->where(
                'nombre',
                'LIKE',
                "%{$buscar}%"
            )

            ->orWhere(
                'telefono',
                'LIKE',
                "%{$buscar}%"
            );
        });
    })

    ->get();

    return view(
        'contactos.index',
        compact(
            'contactos',
            'buscar'
        )
    );
}

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $categorias = Categoria::where(
        'user_id',
        Auth::id()
    )->get();

    return view(
        'contactos.create',
        compact('categorias')
    );
}

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([

        'nombre' => 'required|max:255',

        'telefono' => 'required',

        'categoria_id' => 'required',
    ]);

    $foto = null;

    if ($request->hasFile('foto')) {

        $foto = $request
            ->file('foto')
            ->store(
                'contactos',
                'public'
            );
    }

    Contacto::create([

        'nombre' => $request->nombre,

        'apellido' => $request->apellido,

        'telefono' => $request->telefono,

        'correo' => $request->correo,

        'direccion' => $request->direccion,

        'fecha_nacimiento' =>
            $request->fecha_nacimiento,

        'foto' => $foto,

        'categoria_id' =>
            $request->categoria_id,

        'user_id' => Auth::id(),
    ]);

    return redirect()
        ->route('contactos.index')
        ->with(
            'success',
            'Contacto creado correctamente'
        );
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $contacto = Contacto::findOrFail($id);

    $categorias = Categoria::where(
        'user_id',
        Auth::id()
    )->get();

    return view(
        'contactos.edit',
        compact(
            'contacto',
            'categorias'
        )
    );
}

    /**
     * Update the specified resource in storage.
     */
    public function update(
    Request $request,
    string $id
)
{
    $contacto = Contacto::findOrFail($id);

    $request->validate([
        'nombre' => 'required|max:255',
        'telefono' => 'required',
        'categoria_id' => 'required',
    ]);

    if ($request->hasFile('foto')) {

        $foto = $request
            ->file('foto')
            ->store(
                'contactos',
                'public'
            );

        $contacto->foto = $foto;
    }

    $contacto->update([

        'nombre' => $request->nombre,

        'apellido' => $request->apellido,

        'telefono' => $request->telefono,

        'correo' => $request->correo,

        'direccion' => $request->direccion,

        'fecha_nacimiento' =>
            $request->fecha_nacimiento,

        'categoria_id' =>
            $request->categoria_id,
    ]);

    $contacto->save();

    return redirect()
        ->route('contactos.index')
        ->with(
            'success',
            'Contacto actualizado correctamente'
        );
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $contacto = Contacto::findOrFail($id);

    $contacto->delete();

    return redirect()
        ->route('contactos.index')
        ->with(
            'success',
            'Contacto enviado a papelera'
        );
}
public function papelera()
{
    $contactos = Contacto::onlyTrashed()
        ->where('user_id', Auth::id())
        ->get();

    return view(
        'contactos.papelera',
        compact('contactos')
    );
}

public function restaurar($id)
{
    Contacto::onlyTrashed()
        ->findOrFail($id)
        ->restore();

    return redirect()
        ->route('contactos.papelera')
        ->with(
            'success',
            'Contacto restaurado correctamente'
        );
}

public function eliminarDefinitivo($id)
{
    Contacto::onlyTrashed()
        ->findOrFail($id)
        ->forceDelete();

    return redirect()
        ->route('contactos.papelera')
        ->with(
            'success',
            'Contacto eliminado definitivamente'
        );
}
}
