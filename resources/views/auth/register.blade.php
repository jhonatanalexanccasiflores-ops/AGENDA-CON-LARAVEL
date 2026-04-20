<h2>Registro</h2>

<form method="POST" action="/registro">
@csrf
<input name="nombre">
<input name="apellido">
<input name="usuario">
<input name="password" type="password">
<button>Registrar</button>
</form>

<a href="/login">Volver</a>