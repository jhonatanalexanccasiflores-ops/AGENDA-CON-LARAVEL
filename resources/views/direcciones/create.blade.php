@extends('layouts.app')

@section('content')

<div class="container mt-4">

<div class="card shadow-lg border-0">

<div class="card-header bg-success text-white">
    <h4>📒 Nuevo Contacto</h4>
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

<form action="{{ route('agenda.store') }}" method="POST">
@csrf

<div class="mb-2">
    <label>Nombre</label>
    <input name="nombre" class="form-control" required>
</div>

<div class="mb-2">
    <label>Apellido</label>
    <input name="apellido" class="form-control" required>
</div>

<div class="mb-2">
    <label>Teléfono</label>
    <input name="telefono"
           class="form-control"
           maxlength="9"
           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
           placeholder="Solo números"
           required>
</div>

<div class="mb-2">
    <label>Correo</label>
    <input type="email" name="correo" class="form-control" required>
</div>

<div class="mb-3">
    <label>Dirección</label>
    <input name="direccion" class="form-control" required>
</div>

<button class="btn btn-success">
    Guardar
</button>

<a href="{{ route('agenda.index') }}" class="btn btn-secondary">
    Volver
</a>

</form>

</div>
</div>

</div>

@endsection