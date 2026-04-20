@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="d-flex justify-content-between mb-3">
    <h3>📒 Agenda</h3>

    <div>
        <a href="{{ route('agenda.create') }}" class="btn btn-success">Nuevo</a>
    </div>
</div>

<table class="table table-bordered table-striped">

    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Teléfono</th>
        <th>Correo</th>
        <th>Dirección</th>
        <th>Fecha Registro</th>
        <th>Acciones</th>
    </tr>

    @foreach($direcciones as $d)
    <tr>
        <td>{{ $d->id }}</td>
        <td>{{ $d->nombre }}</td>
        <td>{{ $d->apellido }}</td>
        <td>{{ $d->telefono }}</td>
        <td>{{ $d->correo }}</td>
        <td>{{ $d->direccion }}</td>
        <td>{{ $d->fecha_registro }}</td>

        <td>
            <a href="{{ route('agenda.edit', $d->id) }}" class="btn btn-warning btn-sm">
                Editar
            </a>

            <form action="{{ route('agenda.destroy', $d->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('¿Eliminar?')">
                    Eliminar
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection