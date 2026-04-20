@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-4">

<div class="card shadow-lg">
<div class="card-header bg-primary text-white">
    <h4><i class="bi bi-pencil"></i> Editar Contacto</h4>
</div>

<div class="card-body">

<form action="{{ route('agenda.update', $direccion->id) }}" method="POST">
@csrf
@method('PUT')

<input name="nombre" class="form-control mb-2" value="{{ $direccion->nombre }}">
<input name="apellido" class="form-control mb-2" value="{{ $direccion->apellido }}">

<input name="telefono"
       class="form-control mb-2"
       value="{{ $direccion->telefono }}"
       maxlength="9"
       oninput="this.value=this.value.replace(/[^0-9]/g,'')">

<input name="correo" class="form-control mb-2" value="{{ $direccion->correo }}">
<input name="direccion" class="form-control mb-3" value="{{ $direccion->direccion }}">

<button class="btn btn-primary">
    <i class="bi bi-check-circle"></i> Actualizar
</button>

<a href="/agenda" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Volver
</a>

</form>

</div>
</div>

</div>

@endsection