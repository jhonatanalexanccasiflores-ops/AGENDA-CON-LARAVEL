<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agenda</title>
<style>
body{font-family:Arial;background:#f2f2f2;padding:30px;}
table{width:100%;background:white;border-collapse:collapse;}
th,td{border:1px solid #ccc;padding:10px;text-align:center;}
th{background:#007bff;color:white;}
</style>
</head>
<body>

<h1>AGENDA DE CONTACTOS</h1>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Telefono</th>
<th>Correo</th>
<th>Direccion</th>
</tr>

@foreach($datos as $item)
<tr>
<td>{{ $item->id }}</td>
<td>{{ $item->nombre }}</td>
<td>{{ $item->apellido }}</td>
<td>{{ $item->telefono }}</td>
<td>{{ $item->correo }}</td>
<td>{{ $item->direccion }}</td>
</tr>
@endforeach

</table>

</body>
</html>