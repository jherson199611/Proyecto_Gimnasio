<?php encabezado('Gestión de membresías'); ?>
<p><?= h($mensaje) ?></p>
<form method="POST">
Socio: <select name="socio_id" required><option value="">Seleccione</option>
<?php foreach ($socios as $s): ?>
<option value="<?= (int)$s['id'] ?>"><?= h($s['dni'].' - '.$s['nombres'].' '.$s['apellidos']) ?></option>
<?php endforeach; ?>
</select><br><br>
Plan: <select name="plan_id" required><option value="">Seleccione</option>
<?php foreach ($planes as $p): ?>
<option value="<?= (int)$p['id'] ?>"><?= h($p['nombre'].' - S/ '.$p['precio'].' ('.$p['duracion_dias'].' días)') ?></option>
<?php endforeach; ?>
</select><br><br>
Fecha inicio: <input type="date" name="fecha_inicio" value="<?= date('Y-m-d') ?>" required><br><br>
Fecha fin (opcional, se calcula según el plan): <input type="date" name="fecha_fin"><br><br>
<button>Registrar membresía</button>
</form>
<h2>Membresías registradas</h2>
<table border="1">
<tr><th>ID</th><th>Socio</th><th>Plan</th><th>Inicio</th><th>Fin</th><th>Estado</th></tr>
<?php foreach ($lista as $m): ?>
<tr><td><?= h($m['id']) ?></td><td><?= h($m['dni'].' - '.$m['nombres'].' '.$m['apellidos']) ?></td><td><?= h($m['plan']) ?></td><td><?= h($m['fecha_inicio']) ?></td><td><?= h($m['fecha_fin']) ?></td><td><?= h($m['estado']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
