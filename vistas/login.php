<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Sistema de Gimnasio</title>
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<main class="login-contenedor">
    <section class="login-card">
        <h1>Sistema de Gimnasio</h1>
        <p class="login-intro">Inicia sesión seleccionando tu tipo de acceso.</p>

        <?php if ($error != ''): ?>
            <p class="texto-error" role="alert"><?= h($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label>Tipo de acceso</label>
            <div class="opciones-rol">
                <label class="opcion-rol">
                    <input type="radio" name="tipo_acceso" value="Administrador" required <?= $tipoAcceso == 'Administrador' ? 'checked' : '' ?>>
                    <span class="opcion-contenido">
                        <strong>Administrador</strong>
                        <small>Ingresar al panel administrativo</small>
                    </span>
                </label>
                <label class="opcion-rol">
                    <input type="radio" name="tipo_acceso" value="Cliente" required <?= $tipoAcceso == 'Cliente' ? 'checked' : '' ?>>
                    <span class="opcion-contenido">
                        <strong>Cliente</strong>
                        <small>Ingresar a mi espacio personal</small>
                    </span>
                </label>
            </div>

            <label for="usuario">Usuario</label>
            <input id="usuario" name="usuario" autocomplete="username" value="<?= h($usuario) ?>" required>

            <label for="password">Contraseña</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>

            <button class="boton-login" type="submit">Ingresar</button>
        </form>
    </section>
</main>
</body>
</html>
