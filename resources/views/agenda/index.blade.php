@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between">
<h3>📒 Agenda</h3>
<a href="/agenda/create" class="btn btn-success">Nuevo</a>
</div>

<table class="table table-striped mt-3">
<tr>
<th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Acciones</th>
</tr>

@foreach($direcciones as $d)
<tr>
<td>{{ $d->nombre }} {{ $d->apellido }}</td>
<td>{{ $d->telefono }}</td>
<td>{{ $d->correo }}</td>
<td>
<a href="/agenda/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Editar</a>
<form action="/agenda/{{ $d->id }}" method="POST" style="display:inline">
@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">Eliminar</button>
</form>
</td>
</tr>
@endforeach

</table>

@endsection