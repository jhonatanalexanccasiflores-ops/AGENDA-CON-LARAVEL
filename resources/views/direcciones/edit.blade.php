@extends('layouts.app')

@section('content')

<div class="container mt-4">

<div class="card shadow-lg border-0">

<div class="card-header bg-primary text-white">
    <h4>✏️ Editar Contacto</h4>
</div>

<div class="card-body">

{{-- ERRORES --}}
@if ($errors->any())
<div class="alert alert-danger">
    @foreach ($errors->all() as $error)
        <div>⚠ {{ $error }}</div>
    @endforeach
</div>
@endif

<form action="{{ route('agenda.update', $direccion->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-2">
    <label>Nombre</label>
    <input name="nombre" class="form-control" value="{{ $direccion->nombre }}" required>
</div>

<div class="mb-2">
    <label>Apellido</label>
    <input name="apellido" class="form-control" value="{{ $direccion->apellido }}" required>
</div>

<div class="mb-2">
    <label>Teléfono</label>
    <input name="telefono"
           class="form-control"
           value="{{ $direccion->telefono }}"
           maxlength="9"
           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
           required>
</div>

<div class="mb-2">
    <label>Correo</label>
    <input type="email" name="correo" class="form-control" value="{{ $direccion->correo }}" required>
</div>

<div class="mb-3">
    <label>Dirección</label>
    <input name="direccion" class="form-control" value="{{ $direccion->direccion }}" required>
</div>

<button class="btn btn-primary">
    Actualizar
</button>

<a href="{{ route('agenda.index') }}" class="btn btn-secondary">
    Volver
</a>

</form>

</div>
</div>

</div>

@endsection