@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>👤 Usuarios</h3>
</div>

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @foreach($usuarios as $u)
                <tr>
                    <td>{{ $u->nombre }} {{ $u->apellido }}</td>
                    <td>{{ $u->usuario }}</td>
                    <td>{{ $u->rol }}</td>
                    <td>{{ $u->estado }}</td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>

@endsection