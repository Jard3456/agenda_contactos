<x-app-layout>

<div class="container mt-4">

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<div class="card shadow
        {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

<div class="card-header">
    Lista de contactos
</div>

<div class="card-body">

<div class="card shadow mb-3
{{ auth()->user()->modo_oscuro
? 'bg-secondary text-white'
: '' }}">

    <div class="card-body">

        <form
            method="GET"
            action="{{ route(
                'contactos.index'
            ) }}">

            <div class="row">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="buscar"
                        class="form-control
                        {{ auth()->user()->modo_oscuro
                        ? 'bg-dark text-white border-light'
                        : '' }}"
                        placeholder="Buscar por nombre o teléfono"
                        value="{{ $buscar ?? '' }}">

                </div>

                <div class="col-md-2">

                    <button
                        class="btn btn-primary w-100">

                        Buscar

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<table class="table table-bordered
    @if(auth()->user()->modo_oscuro)
        table-dark
        @endif">

<thead>

<tr>
<th>Foto</th>
<th>Nombre</th>
<th>Teléfono</th>
<th>Correo</th>
<th>Categoría</th>
<th>Acciones</th>
</tr>

</thead>

<tbody>

@forelse($contactos as $contacto)

<tr>

<td>

@if($contacto->foto)

<img
src="{{ asset(
'storage/' .
$contacto->foto
) }}"
width="80">

@endif

</td>

<td>

{{ $contacto->nombre }}

{{ $contacto->apellido }}

</td>

<td>
{{ $contacto->telefono }}
</td>

<td>
{{ $contacto->correo }}
</td>

<td>
{{ $contacto->categoria->nombre ?? 'Sin categoría' }}
</td>

<td>

<a
href="{{ route(
'contactos.edit',
$contacto->id
) }}"
class="btn btn-warning btn-sm">

Editar

</a>

<form
action="{{ route(
'contactos.destroy',
$contacto->id
) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm(
'¿Enviar a papelera?'
)">

Eliminar

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6">
No hay contactos
</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

</x-app-layout>