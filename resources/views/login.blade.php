<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login | Sistema Agenda</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* 🌌 FONDO ELEGANTE PREMIUM */
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family: 'Segoe UI', sans-serif;

    background: url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?auto=format&fit=crop&w=1600&q=80')
    no-repeat center center/cover;
}

/* 🌈 OVERLAY MODERNO */
body::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: linear-gradient(135deg, rgba(13,110,253,0.75), rgba(111,66,193,0.75));
}

/* 🧊 FORMULARIO GLASS */
.login-card{
    position:relative;
    width:430px;
    border-radius:20px;
    overflow:hidden;

    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(20px);

    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.25);
    color:white;
}

/* HEADER MÁS VIVO */
.login-header{
    text-align:center;
    padding:25px;
    background: linear-gradient(135deg, #0d6efd, #6f42c1);
    color:white;
}

/* INPUTS MÁS PRO */
.form-control{
    background: rgba(255,255,255,0.18);
    border:none;
    color:white;
    border-radius:10px;
    padding:12px;
}

.form-control::placeholder{
    color: rgba(255,255,255,0.75);
}

.form-control:focus{
    background: rgba(255,255,255,0.28);
    color:white;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.4);
}

/* BOTÓN MÁS VIVO */
.btn-primary{
    background: linear-gradient(135deg, #0d6efd, #00c6ff);
    border:none;
    font-weight:bold;
    padding:12px;
    border-radius:12px;
    transition:0.3s;
}

.btn-primary:hover{
    transform: scale(1.04);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}

/* LINKS */
a{
    color:#00c6ff;
    font-weight:500;
}

a:hover{
    color:#fff;
}

/* TITULO */
h3{
    font-weight:bold;
    letter-spacing:1px;
}

</style>
</head>

<body>

<div class="card login-card">

    <div class="login-header">
        <h3>🔐 Sistema de Agenda</h3>
        <small>Accede con tu cuenta</small>
    </div>

    <div class="card-body p-4">

        {{-- MENSAJES --}}
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input name="usuario"
                       class="form-control"
                       placeholder="Ingresa tu usuario">
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input name="password"
                       type="password"
                       class="form-control"
                       placeholder="Ingresa tu contraseña">
            </div>

            <button class="btn btn-primary w-100">
                🚀 Ingresar
            </button>
        </form>

        <hr style="opacity:0.3">

        <p class="text-center mb-0">
            ¿No tienes cuenta?
            <a href="/registro">Registrarme</a>
        </p>

    </div>

</div>

</body>
</html>