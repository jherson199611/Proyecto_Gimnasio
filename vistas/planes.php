<?php encabezado('Gestión de planes'); ?>
<p><?= h($mensaje) ?></p>
<form method="POST">
Nombre: <input name="nombre" required><br><br>
Precio: <input type="number" step="0.01" min="0" name="precio" required><br><br>
Duración (días): <input type="number" min="1" name="duracion_dias" required><br><br>
Descripción: <textarea name="descripcion"></textarea><br><br>
<button>Guardar plan</button>
</form>
<h2>Planes registrados</h2>
<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Días</th><th>Descripción</th></tr>
<?php foreach ($planes as $p): ?>
<tr><td><?= h($p['id']) ?></td><td><?= h($p['nombre']) ?></td><td><?= h($p['precio']) ?></td><td><?= h($p['duracion_dias']) ?></td><td><?= h($p['descripcion']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
