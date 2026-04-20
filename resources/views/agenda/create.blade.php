@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-4">

<div class="card shadow-lg border-0">
<div class="card-header bg-success text-white">
    <h4><i class="bi bi-person-plus"></i> Nuevo Contacto</h4>
</div>

<div class="card-body">

@if ($errors->any())
<div class="alert alert-danger">
    @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<form action="{{ route('agenda.store') }}" method="POST">
@csrf

<!-- NOMBRE -->
<div class="mb-3">
<label class="form-label"><i class="bi bi-person"></i> Nombre</label>
<input name="nombre" class="form-control" required>
</div>

<!-- APELLIDO -->
<div class="mb-3">
<label class="form-label"><i class="bi bi-person-badge"></i> Apellido</label>
<input name="apellido" class="form-control" required>
</div>

<!-- TELEFONO SOLO NUMEROS -->
<div class="mb-3">
<label class="form-label"><i class="bi bi-telephone"></i> Teléfono (Perú 9 dígitos)</label>
<input name="telefono"
       class="form-control"
       maxlength="9"
       oninput="this.value=this.value.replace(/[^0-9]/g,'')"
       required>
</div>

<!-- CORREO -->
<div class="mb-3">
<label class="form-label"><i class="bi bi-envelope"></i> Correo</label>
<input type="email" name="correo" class="form-control" required>
</div>

<!-- DIRECCION -->
<div class="mb-3">
<label class="form-label"><i class="bi bi-geo-alt"></i> Dirección</label>
<input name="direccion" class="form-control" required>
</div>

<button class="btn btn-success">
    <i class="bi bi-save"></i> Guardar
</button>

<a href="/agenda" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Volver
</a>

</form>

</div>
</div>

</div>

@endsection