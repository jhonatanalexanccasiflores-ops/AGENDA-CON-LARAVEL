<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema Agenda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="/agenda">📒 Agenda</a>

    <div>
        <a href="/agenda" class="btn btn-outline-light btn-sm">Agenda</a>
        <a href="/usuarios" class="btn btn-outline-light btn-sm">Usuarios</a>
        <a href="/logout" class="btn btn-danger btn-sm">Salir</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>