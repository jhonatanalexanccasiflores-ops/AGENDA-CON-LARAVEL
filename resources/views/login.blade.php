<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistema Agenda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #0d6efd, #6f42c1);
            height: 100vh;
        }

        .login-card{
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .login-header{
            background: #0d6efd;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .btn-primary{
            background: #0d6efd;
            border: none;
        }

        .btn-primary:hover{
            background: #0b5ed7;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">

<div class="container" style="max-width:420px">

    <div class="card login-card">

        <div class="login-header">
            <h3>🔐 Sistema de Agenda</h3>
            <small>Inicia sesión para continuar</small>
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

            {{-- FORM LOGIN CORRECTO --}}
            <form method="POST" action="/login" autocomplete="off">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input name="usuario"
                           class="form-control"
                           placeholder="Ingrese su usuario"
                           autocomplete="off">
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input name="password"
                           type="password"
                           class="form-control"
                           placeholder="Ingrese su contraseña"
                           autocomplete="new-password">
                </div>

                <button class="btn btn-primary w-100 py-2">
                    Ingresar
                </button>
            </form>

            <hr>

            <p class="text-center mb-0">
                ¿No tienes cuenta?
                <a href="/registro">Registrarse</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>