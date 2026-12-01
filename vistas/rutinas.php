<?php encabezado('Gestión de rutinas'); ?>
<p><?= h($mensaje) ?></p>
<h2>Registrar rutina</h2>
<form method="POST">
<input type="hidden" name="accion" value="registrar">
Nombre: <input name="nombre" required><br><br>
Nivel: <select name="nivel" required><option>Básico</option><option>Intermedio</option><option>Avanzado</option></select><br><br>
Descripción: <textarea name="descripcion"></textarea><br><br>
<button>Registrar</button>
</form>
<h2>Rutinas registradas</h2>
<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Nivel</th><th>Descripción</th><th>Actualizar</th></tr>
<?php foreach ($rutinas as $r): ?>
<tr>
<td><?= h($r['id']) ?></td><td><?= h($r['nombre']) ?></td><td><?= h($r['nivel']) ?></td><td><?= h($r['descripcion']) ?></td>
<td>
<form method="POST">
<input type="hidden" name="accion" value="actualizar">
<input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
<input name="nombre" value="<?= h($r['nombre']) ?>" required>
<select name="nivel">
<?php foreach (array('Básico','Intermedio','Avanzado') as $n): ?>
<option <?= $r['nivel'] == $n ? 'selected' : '' ?>><?= h($n) ?></option>
<?php endforeach; ?>
</select>
<input name="descripcion" value="<?= h($r['descripcion']) ?>">
<button>Actualizar</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
