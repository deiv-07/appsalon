<h1 class="nombre-pagina">Recuperar Contraseña</h1>
<p class="descripcion-pagina">Por favor crea una nueva contraseña</p>

<?php
    include_once __DIR__ .  "/../templates/alertas.php";
?>

<?php if($error) return; ?>
<form class="formulario" method="POST">
    <div class="campo">
        <label for="password">Password</label>
        <input 
        type="password"
        id="password"
        name="password"
        placeholder="Tu nueva Contraseña "
        />
    </div>

    <input type="submit" class="boton" value="Guardar cambios">
</form>


<div class="acciones">
    <a href="/"> ¿Ya tienes una cuenta? Inicia Sesión</a>
    <a href="/crear-cuenta">¿Aún no tienes cuenta? Crea una </a>
</div>