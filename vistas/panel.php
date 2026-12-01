<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo | Sistema de Gimnasio</title>
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<header class="barra-superior">
    <a class="marca" href="index.php">Sistema de Gimnasio</a>
    <nav class="nav-superior">
        <span>Bienvenido, <?= h($_SESSION['usuario']['nombre']) ?></span>
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</header>
<main class="contenedor">
    <h1>Panel del administrador</h1>
    <p class="subtitulo-pagina">Selecciona el módulo que deseas administrar.</p>
    <section class="tarjetas-menu">
        <?php foreach ($modulos as $modulo): ?>
            <article class="tarjeta-modulo">
                <h3><?= h($modulo[0]) ?></h3>
                <p><?= h($modulo[2]) ?></p>
                <a class="enlace-cuadro" href="<?= h($modulo[1]) ?>">Abrir módulo</a>
            </article>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
