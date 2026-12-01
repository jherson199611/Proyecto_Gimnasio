<?php encabezado('Gestión de socios'); ?>
<p><?= h($mensaje) ?></p>
<h2><?= $editar ? 'Editar socio' : 'Registrar socio' ?></h2>
<form method="POST">
<input type="hidden" name="accion" value="<?= $editar ? 'editar' : 'guardar' ?>">
<?php if ($editar): ?><input type="hidden" name="id" value="<?= h($editar['id']) ?>"><?php endif; ?>
DNI: <input name="dni" maxlength="8" value="<?= h($editar ? $editar['dni'] : '') ?>" required><br><br>
Nombres: <input name="nombres" value="<?= h($editar ? $editar['nombres'] : '') ?>" required><br><br>
Apellidos: <input name="apellidos" value="<?= h($editar ? $editar['apellidos'] : '') ?>" required><br><br>
Teléfono: <input name="telefono" value="<?= h($editar ? $editar['telefono'] : '') ?>"><br><br>
Correo: <input type="email" name="correo" value="<?= h($editar ? $editar['correo'] : '') ?>"><br><br>
Dirección: <input name="direccion" value="<?= h($editar ? $editar['direccion'] : '') ?>"><br><br>
<button>Guardar</button>
<?php if ($editar): ?> <a href="index.php">Cancelar</a><?php endif; ?>
</form>
<hr>
<h2>Registrar asistencia por DNI</h2>
<form method="POST">
<input type="hidden" name="accion" value="asistencia">
DNI: <input name="dni_asistencia" maxlength="8" required>
Observación: <input name="observacion">
<button>Marcar asistencia</button>
</form>
<hr>
<h2>Socios registrados</h2>
<table border="1">
<tr><th>DNI</th><th>Nombres</th><th>Teléfono</th><th>Plan</th><th>Estado</th><th>Acción</th></tr>
<?php foreach ($socios as $s): ?>
<tr>
<td><?= h($s['dni']) ?></td>
<td><?= h($s['nombres'].' '.$s['apellidos']) ?></td>
<td><?= h($s['telefono']) ?></td>
<td><?= h($s['nombre_plan'] ? $s['nombre_plan'] : 'Sin plan') ?></td>
<td><?= h($s['estado_membresia'] ? $s['estado_membresia'] : 'Sin membresía') ?></td>
<td><a href="?editar_id=<?= (int)$s['id'] ?>">Editar</a></td>
</tr>
<?php endforeach; ?>
</table>
<h2>Membresías por vencer (5 días) o vencidas</h2>
<table border="1">
<tr><th>DNI</th><th>Socio</th><th>Plan</th><th>Vence</th><th>Estado</th><th>Días</th></tr>
<?php foreach ($porVencer as $s): ?>
<tr>
<td><?= h($s['dni']) ?></td>
<td><?= h($s['nombres'].' '.$s['apellidos']) ?></td>
<td><?= h($s['plan']) ?></td>
<td><?= h($s['fecha_fin']) ?></td>
<td><?= h($s['estado']) ?></td>
<td><?= h($s['dias_restantes']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
