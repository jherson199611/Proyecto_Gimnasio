<?php encabezado('Registro de asistencias'); ?>
<p><?= h($mensaje) ?></p>
<form method="POST">
Socio: <select name="socio_id" required><option value="">Seleccione</option>
<?php foreach ($socios as $s): ?>
<option value="<?= (int)$s['id'] ?>"><?= h($s['dni'].' - '.$s['nombres'].' '.$s['apellidos']) ?></option>
<?php endforeach; ?>
</select><br><br>
Fecha y hora: <input type="datetime-local" name="fecha_hora" value="<?= date('Y-m-d\TH:i') ?>" required><br><br>
Observación: <input name="observacion" maxlength="150"><br><br>
<button>Registrar asistencia</button>
</form>
<h2>Asistencias</h2>
<table border="1">
<tr><th>ID</th><th>Socio</th><th>Fecha y hora</th><th>Observación</th></tr>
<?php foreach ($lista as $a): ?>
<tr><td><?= h($a['id']) ?></td><td><?= h($a['dni'].' - '.$a['nombres'].' '.$a['apellidos']) ?></td><td><?= h($a['fecha_hora']) ?></td><td><?= h($a['observacion']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
