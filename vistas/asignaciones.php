<?php encabezado('Asignación de rutinas'); ?>
<p><?= h($mensaje) ?></p>
<form method="POST">
<input type="hidden" name="accion" value="asignar">
Socio: <select name="socio_id" required><option value="">Seleccione</option>
<?php foreach ($socios as $s): ?>
<option value="<?= (int)$s['id'] ?>"><?= h($s['dni'].' - '.$s['nombres'].' '.$s['apellidos']) ?></option>
<?php endforeach; ?>
</select><br><br>
Rutina: <select name="rutina_id" required><option value="">Seleccione</option>
<?php foreach ($rutinas as $r): ?>
<option value="<?= (int)$r['id'] ?>"><?= h($r['nombre'].' ('.$r['nivel'].')') ?></option>
<?php endforeach; ?>
</select><br><br>
Fecha inicio: <input type="date" name="fecha_inicio" value="<?= date('Y-m-d') ?>" required><br><br>
Fecha fin: <input type="date" name="fecha_fin"><br><br>
<button>Asignar rutina</button>
</form>
<h2>Asignaciones</h2>
<table border="1">
<tr><th>ID</th><th>Socio</th><th>Rutina</th><th>Inicio</th><th>Fin</th><th>Estado</th><th>Acción</th></tr>
<?php foreach ($lista as $a): ?>
<tr>
<td><?= h($a['id']) ?></td><td><?= h($a['dni'].' - '.$a['nombres'].' '.$a['apellidos']) ?></td><td><?= h($a['rutina']) ?></td><td><?= h($a['fecha_inicio']) ?></td><td><?= h($a['fecha_fin']) ?></td><td><?= h($a['estado']) ?></td>
<td>
<?php if (strtolower($a['estado']) == 'activa'): ?>
<form method="POST">
<input type="hidden" name="accion" value="finalizar">
<input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
<button>Finalizar</button>
</form>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
