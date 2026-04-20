<h2>Login</h2>

@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif

<form method="POST" action="/login">
@csrf
<input name="usuario" placeholder="Usuario">
<input name="password" type="password" placeholder="Password">
<button>Ingresar</button>
</form>

<a href="/registro">Registrarse</a>