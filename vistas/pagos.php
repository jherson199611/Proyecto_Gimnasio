<?php encabezado('Registro de pagos'); ?>
<p><?= h($mensaje) ?></p>
<form method="POST">
Membresía: <select name="membresia_id" required><option value="">Seleccione</option>
<?php foreach ($membresias as $m): ?>
<option value="<?= (int)$m['id'] ?>">#<?= (int)$m['id'] ?> - <?= h($m['dni'].' '.$m['nombres'].' '.$m['apellidos'].' / '.$m['plan']) ?></option>
<?php endforeach; ?>
</select><br><br>
Fecha: <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required><br><br>
Monto: <input type="number" step="0.01" min="0" name="monto" required><br><br>
Método: <select name="metodo" required><option value="">Seleccione</option><option>Efectivo</option><option>Yape</option><option>Tarjeta</option></select><br><br>
Referencia: <input name="referencia" maxlength="100"><br><br>
<button>Registrar pago</button>
</form>
<h2>Pagos registrados</h2>
<table border="1">
<tr><th>ID</th><th>Membresía</th><th>Socio</th><th>Fecha</th><th>Monto</th><th>Método</th><th>Referencia</th></tr>
<?php foreach ($lista as $p): ?>
<tr><td><?= h($p['id']) ?></td><td><?= h($p['membresia_id']) ?></td><td><?= h($p['dni'].' - '.$p['nombres'].' '.$p['apellidos']) ?></td><td><?= h($p['fecha']) ?></td><td><?= h($p['monto']) ?></td><td><?= h($p['metodo']) ?></td><td><?= h($p['referencia']) ?></td></tr>
<?php endforeach; ?>
</table>
<?php pie(); ?>
