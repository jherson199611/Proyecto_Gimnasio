<?php encabezado('Seguimiento del progreso físico'); ?>
<p><?= h($mensaje) ?></p>
<form method="GET">
Socio: <select name="socio_id" onchange="this.form.submit()">
<option value="">Seleccione</option>
<?php foreach ($socios as $s): ?>
<option value="<?= (int)$s['id'] ?>" <?= $socioId == (int)$s['id'] ? 'selected' : '' ?>><?= h($s['dni'].' - '.$s['nombres'].' '.$s['apellidos']) ?></option>
<?php endforeach; ?>
</select>
</form>
<?php if ($socioId > 0): ?>
<h2>Registrar medidas</h2>
<form method="POST">
<input type="hidden" name="accion" value="medida">
<input type="hidden" name="socio_id" value="<?= $socioId ?>">
Peso (kg): <input type="number" step="0.01" name="peso" required><br><br>
Altura (m): <input type="number" step="0.01" name="altura" required><br><br>
Cintura (cm): <input type="number" step="0.01" name="cintura"><br><br>
Pecho (cm): <input type="number" step="0.01" name="pecho"><br><br>
Observaciones: <input name="observaciones"><br><br>
<button>Guardar medidas</button>
</form>
<h2>Historial de medidas</h2>
<table border="1">
<tr><th>Fecha</th><th>Peso</th><th>Altura</th><th>Cintura</th><th>Pecho</th><th>Observaciones</th></tr>
<?php foreach ($medidas as $m): ?>
<tr><td><?= h($m['fecha']) ?></td><td><?= h($m['peso']) ?></td><td><?= h($m['altura']) ?></td><td><?= h($m['cintura']) ?></td><td><?= h($m['pecho']) ?></td><td><?= h($m['observaciones']) ?></td></tr>
<?php endforeach; ?>
</table>
<hr>
<h2>Asignar rutina según el plan</h2>
<?php if ($rutinasDisponibles): ?>
<form method="POST">
<input type="hidden" name="accion" value="rutina">
<input type="hidden" name="socio_id" value="<?= $socioId ?>">
Rutina: <select name="rutina_id" required>
<?php foreach ($rutinasDisponibles as $r): ?>
<option value="<?= (int)$r['id'] ?>"><?= h($r['nombre'].' ('.$r['nivel'].')') ?></option>
<?php endforeach; ?>
</select><br><br>
Inicio: <input type="date" name="fecha_inicio" value="<?= date('Y-m-d') ?>" required><br><br>
Fin (opcional): <input type="date" name="fecha_fin"><br><br>
<button>Asignar rutina</button>
</form>
<?php else: ?>
<p>El socio no tiene una membresía vigente o no hay rutinas disponibles para su plan.</p>
<?php endif; ?>
<h2>Rutina activa</h2>
<?php if ($rutinaActiva): ?>
<p><?= h($rutinaActiva['rutina'].' - '.$rutinaActiva['nivel'].' - Desde '.$rutinaActiva['fecha_inicio']) ?></p>
<p><?= h($rutinaActiva['descripcion']) ?></p>
<?php if ($ejercicios): ?>
<table border="1">
<tr><th>Ejercicio</th><th>Músculo</th><th>Series</th><th>Repeticiones</th><th>Descanso (seg.)</th></tr>
<?php foreach ($ejercicios as $e): ?>
<tr><td><?= h($e['ejercicio']) ?></td><td><?= h($e['musculo']) ?></td><td><?= h($e['series']) ?></td><td><?= h($e['repeticiones']) ?></td><td><?= h($e['descanso_seg']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p>La rutina no tiene ejercicios detallados.</p>
<?php endif; ?>
<?php else: ?>
<p>No hay una rutina activa asignada.</p>
<?php endif; ?>
<?php endif; ?>
<?php pie(); ?>
