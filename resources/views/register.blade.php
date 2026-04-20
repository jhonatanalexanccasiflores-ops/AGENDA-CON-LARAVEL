<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro | Sistema Agenda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #198754, #0d6efd);
            height: 100vh;
        }

        .register-card{
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .register-header{
            background: #198754;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .form-control:focus{
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25,135,84,.25);
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">

<div class="container" style="max-width:450px">

    <div class="card register-card">

        <div class="register-header">
            <h3>📝 Crear Cuenta</h3>
            <small>Regístrate para acceder al sistema</small>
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

            {{-- VALIDACIONES LARAVEL --}}
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- FORMULARIO --}}
            <form method="POST" action="/registro" autocomplete="off">

                @csrf

                {{-- NOMBRE --}}
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input name="nombre"
                           class="form-control"
                           value="{{ old('nombre') }}"
                           placeholder="Ingrese su nombre"
                           autocomplete="off">
                </div>

                {{-- APELLIDO --}}
                <div class="mb-3">
                    <label class="form-label">Apellido</label>
                    <input name="apellido"
                           class="form-control"
                           value="{{ old('apellido') }}"
                           placeholder="Ingrese su apellido"
                           autocomplete="off">
                </div>

                {{-- USUARIO --}}
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input name="usuario"
                           class="form-control"
                           value="{{ old('usuario') }}"
                           placeholder="Cree un usuario"
                           autocomplete="off">
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input name="password"
                           type="password"
                           class="form-control"
                           placeholder="Cree una contraseña"
                           autocomplete="new-password">
                </div>

                {{-- BOTÓN CREAR --}}
                <button class="btn btn-success w-100 py-2">
                    Crear cuenta
                </button>

                {{-- BOTÓN VOLVER --}}
                <a href="/login" class="btn btn-secondary w-100 mt-2">
                    ⬅ Volver al login
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>