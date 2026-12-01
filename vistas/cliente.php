<?php encabezado('Mi espacio'); ?>
<p class="subtitulo-pagina">Bienvenido, <?= h($_SESSION['usuario']['nombre']) ?>. Aquí puedes consultar tu información del gimnasio.</p>

<?php if ($mensaje != ''): ?>
    <p class="alerta"><?= h($mensaje) ?></p>
<?php else: ?>
    <section class="seccion-cliente">
        <article class="tarjeta-dato">
            <div class="dato-etiqueta">Socio</div>
            <div class="dato-valor"><?= h($socio['nombres'] . ' ' . $socio['apellidos']) ?></div>
            <p class="nota-ayuda">DNI: <?= h($socio['dni']) ?></p>
        </article>
        <article class="tarjeta-dato">
            <div class="dato-etiqueta">Asistencias este mes</div>
            <div class="dato-valor"><?= h($asistenciasMes) ?></div>
            <p class="nota-ayuda">Registros de asistencia del mes actual.</p>
        </article>
        <article class="tarjeta-dato">
            <div class="dato-etiqueta">Membresía más reciente</div>
            <?php if ($membresia): ?>
                <div class="dato-valor"><?= h($membresia['plan']) ?></div>
                <p class="nota-ayuda">Estado: <?= h($membresia['estado']) ?> · Vence: <?= h($membresia['fecha_fin']) ?></p>
            <?php else: ?>
                <div class="dato-valor">Sin membresía</div>
                <p class="nota-ayuda">Aún no tienes una membresía registrada.</p>
            <?php endif; ?>
        </article>
        <article class="tarjeta-dato">
            <div class="dato-etiqueta">Último seguimiento físico</div>
            <?php if ($progreso): ?>
                <div class="dato-valor"><?= h($progreso['peso'] !== null ? $progreso['peso'] . ' kg' : 'Registrado') ?></div>
                <p class="nota-ayuda">Fecha: <?= h($progreso['fecha']) ?><?php if ($progreso['altura'] !== null): ?> · Altura: <?= h($progreso['altura']) ?> m<?php endif; ?></p>
            <?php else: ?>
                <div class="dato-valor">Sin registros</div>
                <p class="nota-ayuda">Todavía no se ha registrado tu progreso.</p>
            <?php endif; ?>
        </article>
    </section>

    <h2>Mis rutinas activas</h2>
    <?php if ($asignaciones): ?>
        <section class="tarjetas-menu">
            <?php foreach ($asignaciones as $asignacion): ?>
                <article class="tarjeta-modulo">
                    <h3><?= h($asignacion['rutina']) ?></h3>
                    <p>Nivel: <?= h($asignacion['nivel']) ?><br>Inicio: <?= h($asignacion['fecha_inicio']) ?></p>
                    <?php if (!empty($asignacion['descripcion'])): ?><p><?= h($asignacion['descripcion']) ?></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <p>Aún no tienes rutinas asignadas.</p>
    <?php endif; ?>
<?php endif; ?>
<?php pie(); ?>
