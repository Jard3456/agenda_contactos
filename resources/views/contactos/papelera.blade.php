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
Papelera de contactos
</div>

<div class="card-body">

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
width="70">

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

<form
action="{{ route(
'contactos.restaurar',
$contacto->id
) }}"
method="POST"
style="display:inline;">

@csrf
@method('PUT')

<button
class="btn btn-success btn-sm">

Restaurar

</button>

</form>

<form
action="{{ route(
'contactos.eliminarDefinitivo',
$contacto->id
) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm(
'¿Eliminar definitivamente?'
)">

Eliminar

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="5">
No hay contactos eliminados
</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

</x-app-layout>