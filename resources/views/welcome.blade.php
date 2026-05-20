<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Bienvenido</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* 🌐 FONDO PROFESIONAL */
body{
    margin:0;
    height:100vh;
    font-family: 'Segoe UI', sans-serif;

    background: url('https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1600&q=80')
    no-repeat center center/cover;

    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

/* 🌑 OVERLAY */
body::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.75);
}

/* 📦 CONTENEDOR */
.panel{
    position:relative;
    width:520px;

    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(18px);

    border:1px solid rgba(255,255,255,0.15);
    border-radius:18px;

    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    padding:35px;
}

/* TITULO */
.title{
    font-size:24px;
    font-weight:700;
    text-align:center;
}

/* SUBTITULO */
.subtitle{
    text-align:center;
    font-size:13px;
    opacity:0.8;
    margin-bottom:20px;
}

/* INFO USER */
.info-box{
    background: rgba(255,255,255,0.07);
    padding:15px;
    border-radius:12px;
}

.info-box p{
    margin:6px 0;
    font-size:14px;
}

/* BOTONES */
.btn-custom{
    width:100%;
    margin-top:12px;
    padding:12px;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
}

/* BOTÓN AGENDA */
.btn-primary{
    background: linear-gradient(135deg, #2563eb, #06b6d4);
    border:none;
}

.btn-primary:hover{
    transform: scale(1.03);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

/* BOTÓN LOGOUT */
.btn-danger{
    background: linear-gradient(135deg, #ef4444, #991b1b);
    border:none;
}

.btn-danger:hover{
    transform: scale(1.03);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

/* ICONO */
.icon{
    font-size:40px;
    text-align:center;
    margin-bottom:5px;
}

</style>
</head>

<body>

<div class="panel">

    <div class="icon">👤</div>

    <div class="title">Bienvenido al Sistema</div>
    <div class="subtitle">Panel de control de Agenda de Contactos</div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- INFORMACIÓN -->
    <div class="info-box">

        <p><strong>ID:</strong> {{ $usuario->id }}</p>
        <p><strong>Nombre:</strong> {{ $usuario->nombre }} {{ $usuario->apellido }}</p>
        <p><strong>Usuario:</strong> {{ $usuario->usuario }}</p>
        <p><strong>Rol:</strong> {{ $usuario->rol }}</p>

    </div>

    <!-- BOTONES -->
    <a href="/agenda" class="btn btn-primary btn-custom">
        🚀 Acceder a la Agenda
    </a>

    <a href="/logout" class="btn btn-danger btn-custom">
        🔒 Cerrar sesión
    </a>

</div>

</body>
</html>