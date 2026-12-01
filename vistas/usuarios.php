<?php
encabezado('Gestión de usuarios');
if ($mensaje != '') echo '<p class="alerta">'.h($mensaje).'</p>';
?>
<h2>Registrar usuario</h2>
<form method="POST">
    <label for="nombre">Nombre</label><br><input id="nombre" name="nombre" required><br><br>
    <label for="usuario">Usuario</label><br><input id="usuario" name="usuario" required><br><br>
    <label for="correo">Correo electrónico</label><br><input id="correo" type="email" name="correo"><br><br>
    <label for="password">Contraseña</label><br><input id="password" type="password" name="password" required><br><br>
    <label for="rol_id">Rol</label><br>
    <select id="rol_id" name="rol_id" required>
        <option value="">Seleccione un rol</option>
        <?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= h($r['nombre']) ?></option><?php endforeach; ?>
    </select><br><br>
    <button type="submit">Registrar usuario</button>
    <p class="nota-ayuda">Para crear una cuenta de Cliente, primero registra al socio y utiliza el mismo correo electrónico en ambos registros.</p>
</form>
<h2>Usuarios registrados</h2>
<table>
    <tr><th>ID</th><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th></tr>
    <?php foreach ($usuarios as $u): ?>
        <tr><td><?= h($u['id']) ?></td><td><?= h($u['nombre']) ?></td><td><?= h($u['usuario']) ?></td><td><?= h($u['correo']) ?></td><td><?= h($u['rol']) ?></td><td><?= $u['estado'] ? 'Activo' : 'Inactivo' ?></td></tr>
    <?php endforeach; ?>
</table>
<?php pie(); ?>
