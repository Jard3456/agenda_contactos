<x-app-layout>

<div class="container mt-4">

<div class="card shadow
        {{ auth()->user()->modo_oscuro
            ? 'bg-secondary text-white'
            : '' }}">

<div class="card-header">
Editar contacto
</div>

<div class="card-body">

<form
action="{{ route(
'contactos.update',
$contacto->id
) }}"
method="POST"
enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Nombre
</label>

<input
type="text"
name="nombre"
class="form-control"
value="{{ $contacto->nombre }}"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Apellido
</label>

<input
type="text"
name="apellido"
class="form-control"
value="{{ $contacto->apellido }}">

</div>

</div>

<div class="mb-3">

<label class="form-label">
Teléfono
</label>

<input
type="text"
name="telefono"
class="form-control"
value="{{ $contacto->telefono }}"
required>

</div>

<div class="mb-3">

<label class="form-label">
Correo
</label>

<input
type="email"
name="correo"
class="form-control"
value="{{ $contacto->correo }}">

</div>

<div class="mb-3">

<label class="form-label">
Dirección
</label>

<textarea
name="direccion"
class="form-control">{{ $contacto->direccion }}</textarea>

</div>

<div class="mb-3">

<label class="form-label">
Fecha nacimiento
</label>

<input
type="date"
name="fecha_nacimiento"
class="form-control"
value="{{ $contacto->fecha_nacimiento }}">

</div>

<div class="mb-3">

<label class="form-label">
Categoría
</label>

<select
name="categoria_id"
class="form-control"
required>

@foreach($categorias as $categoria)

<option
value="{{ $categoria->id }}"
{{ $categoria->id ==
$contacto->categoria_id
? 'selected'
: '' }}>

{{ $categoria->nombre }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label class="form-label">
Nueva foto
</label>

<input
type="file"
name="foto"
class="form-control">

</div>

<button
type="submit"
class="btn btn-primary">

Actualizar contacto

</button>

</form>

</div>

</div>

</div>

</x-app-layout>