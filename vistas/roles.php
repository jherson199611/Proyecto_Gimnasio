<?php encabezado('Gestión de roles'); ?>
<p><?= h($mensaje) ?></p>
<form method="POST">Nombre: <input name="nombre" required><br><br>Descripción: <input name="descripcion"><br><br><button>Registrar rol</button></form>
<h2>Roles registrados</h2>
<table border="1">
<tr><th>ID</th><th>Nombre</th><th>Descripción</th></tr>
<?php foreach ($roles as $r): ?>
<tr><td><?= h($r['id']) ?></td><td><?= h($r['nombre']) ?></td><td><?= h($r['descripcion']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
