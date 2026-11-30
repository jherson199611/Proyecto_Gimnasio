<?php
require_once __dir__ . '/../config/conexion.php';

class socio {
    private $db;

    public function __construct() {
        $this->db = conexion::conectar();
    }

    public function registrar($dni, $nombres, $apellidos, $telefono, $correo, $direccion) {
        $sql = "insert into socios (dni, nombres, apellidos, telefono, correo, direccion, fecha_registro) 
                values (:dni, :nombres, :apellidos, :telefono, :correo, :direccion, curdate())";
        $stmt = $this->db->prepare($sql);
        $stmt->bindvalue(':dni', $dni);
        $stmt->bindvalue(':nombres', $nombres);
        $stmt->bindvalue(':apellidos', $apellidos);
        $stmt->bindvalue(':telefono', $telefono);
        $stmt->bindvalue(':correo', $correo);
        $stmt->bindvalue(':direccion', $direccion);
        return $stmt->execute();
    }

    public function editar($id, $dni, $nombres, $apellidos, $telefono, $correo, $direccion) {
        $sql = "update socios set dni = :dni, nombres = :nombres, apellidos = :apellidos, 
                telefono = :telefono, correo = :correo, direccion = :direccion 
                where id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindvalue(':dni', $dni);
        $stmt->bindvalue(':nombres', $nombres);
        $stmt->bindvalue(':apellidos', $apellidos);
        $stmt->bindvalue(':telefono', $telefono);
        $stmt->bindvalue(':correo', $correo);
        $stmt->bindvalue(':direccion', $direccion);
        $stmt->bindvalue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function buscarporid($id) {
        $sql = "select * from socios where id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindvalue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarpordni($dni) {
        $sql = "select * from socios where dni = :dni";
        $stmt = $this->db->prepare($sql);
        $stmt->bindvalue(':dni', $dni);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listar() {
        $this->actualizarvencimientos();
        $sql = "select s.*, m.fecha_inicio, m.fecha_fin, m.estado as estado_membresia, p.nombre as nombre_plan
                from socios s
                left join membresias m on s.id = m.socio_id 
                    and m.id = (select max(id) from membresias where socio_id = s.id)
                left join planes p on m.plan_id = p.id
                order by s.id desc";
        $stmt = $this->db->query($sql);
        return $stmt->fetchall(PDO::FETCH_ASSOC);
    }

    public function actualizarvencimientos() {
        $this->db->query("update membresias set estado = 'vencida' where fecha_fin < curdate() and estado = 'vigente'");
    }

    public function verporvencer($dias = 5) {
        $this->actualizarvencimientos();
        $sql = "select s.id, s.dni, s.nombres, s.apellidos, s.telefono, p.nombre as plan, m.fecha_fin, m.estado,
                datediff(m.fecha_fin, curdate()) as dias_restantes
                from membresias m
                inner join socios s on m.socio_id = s.id
                inner join planes p on m.plan_id = p.id
                where m.estado = 'vencida' or (m.estado = 'vigente' and datediff(m.fecha_fin, curdate()) <= :dias)
                order by m.fecha_fin asc";
        $stmt = $this->db->prepare($sql);
        $stmt->bindvalue(':dias', $dias, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchall(PDO::FETCH_ASSOC);
    }

    public function registrarasistencia($dni, $observacion = '') {
        $this->actualizarvencimientos();
        $sql = "select s.id, s.nombres, s.apellidos, m.estado, m.fecha_fin
                from socios s
                inner join membresias m on s.id = m.socio_id
                where s.dni = :dni
                order by m.id desc limit 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindvalue(':dni', $dni);
        $stmt->execute();
        $socio = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$socio) {
            return "el socio no existe o no tiene membresia registrada";
        }

        if ($socio['estado'] != 'vigente') {
            return "acceso denegado: membresia " . $socio['estado'] . " (" . $socio['fecha_fin'] . ")";
        }

        $sqlinsert = "insert into asistencias (socio_id, fecha_hora, observacion) values (:socio_id, now(), :observacion)";
        $stmtinsert = $this->db->prepare($sqlinsert);
        $stmtinsert->bindvalue(':socio_id', $socio['id'], PDO::PARAM_INT);
        $stmtinsert->bindvalue(':observacion', $observacion);
        $stmtinsert->execute();

        return "asistencia registrada: " . $socio['nombres'] . " " . $socio['apellidos'];
    }
}
    $modelo = new socio();
    $mensaje = "";
    $error = "";

    if (isset($_POST['accion']) && $_POST['accion'] == 'registrar') {
        if (strlen($_POST['dni']) == 8) {
            $modelo->registrar($_POST['dni'], $_POST['nombres'], $_POST['apellidos'], $_POST['telefono'], $_POST['correo'], $_POST['direccion']);
            $mensaje = "socio registrado exitosamente";
        } else {
            $error = "el dni debe tener 8 digitos";
        }
    }

    if (isset($_POST['accion']) && $_POST['accion'] == 'editar') {
        $modelo->editar($_POST['id'], $_POST['dni'], $_POST['nombres'], $_POST['apellidos'], $_POST['telefono'], $_POST['correo'], $_POST['direccion']);
        $mensaje = "socio actualizado correctamente";
    }

    if (isset($_POST['accion']) && $_POST['accion'] == 'asistencia') {
        $mensaje = $modelo->registrarasistencia($_POST['dni_asistencia'], $_POST['observacion']);
    }

    $lista_socios = $modelo->listar();
    $por_vencer = $modelo->verporvencer();
    $socio_editar = null;
    if (isset($_GET['editar_id'])) {
        $socio_editar = $modelo->buscarporid($_GET['editar_id']);
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>sistema de socios</title>
    </head>
    <body>

        <h1>panel de gestion de socios</h1>
        
        <?php if($mensaje): ?><p><?= $mensaje ?></p><?php endif; ?>
        <?php if($error): ?><p><?= $error ?></p><?php endif; ?>

        <h2><?= $socio_editar ? 'editar socio' : 'registrar nuevo socio' ?></h2>
        <form method="POST">
            <input type="hidden" name="accion" value="<?= $socio_editar ? 'editar' : 'registrar' ?>">
            <?php if($socio_editar): ?>
                <input type="hidden" name="id" value="<?= $socio_editar['id'] ?>">
            <?php endif; ?>
            
            <label>dni:</label> <input type="text" name="dni" value="<?= $socio_editar ? $socio_editar['dni'] : '' ?>" required><br><br>
            <label>nombres:</label> <input type="text" name="nombres" value="<?= $socio_editar ? $socio_editar['nombres'] : '' ?>" required><br><br>
            <label>apellidos:</label> <input type="text" name="apellidos" value="<?= $socio_editar ? $socio_editar['apellidos'] : '' ?>" required><br><br>
            <label>telefono:</label> <input type="text" name="telefono" value="<?= $socio_editar ? $socio_editar['telefono'] : '' ?>"><br><br>
            <label>correo:</label> <input type="email" name="correo" value="<?= $socio_editar ? $socio_editar['correo'] : '' ?>"><br><br>
            <label>direccion:</label> <input type="text" name="direccion" value="<?= $socio_editar ? $socio_editar['direccion'] : '' ?>"><br><br>
            
            <button type="submit"><?= $socio_editar ? 'actualizar' : 'guardar' ?></button>
            <?php if($socio_editar): ?><a href="socio.php">cancelar</a><?php endif; ?>
        </form>

        <hr>

        <h2>registrar asistencia</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="asistencia">
            <label>dni del socio:</label> <input type="text" name="dni_asistencia" required><br><br>
            <label>observacion (opcional):</label> <input type="text" name="observacion"><br><br>
            <button type="submit">marcar asistencia</button>
        </form>

        <hr>

        <h2>lista general de socios</h2>
        <table border="1">
            <tr>
                <th>dni</th><th>nombres completos</th><th>telefono</th><th>plan actual</th><th>estado</th><th>acciones</th>
            </tr>
            <?php foreach($lista_socios as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['dni']) ?></td>
                <td><?= htmlspecialchars($s['nombres'] . ' ' . $s['apellidos']) ?></td>
                <td><?= htmlspecialchars($s['telefono'] ?? '-') ?></td>
                <td><?= htmlspecialchars($s['nombre_plan'] ?? 'sin plan') ?></td>
                <td><?= htmlspecialchars($s['estado_membresia'] ?? 'sin membresia') ?></td>
                <td><a href="socio.php?editar_id=<?= $s['id'] ?>">editar</a></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <hr>

        <h2>socios por vencer (5 dias)</h2>
        <table border="1">
            <tr>
                <th>dni</th><th>nombres</th><th>plan</th><th>vence</th><th>estado</th><th>dias restantes</th>
            </tr>
            <?php if(empty($por_vencer)): ?>
                <tr><td colspan="6">no hay membresias por vencer</td></tr>
            <?php else: ?>
                <?php foreach($por_vencer as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['dni']) ?></td>
                    <td><?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos']) ?></td>
                    <td><?= htmlspecialchars($p['plan']) ?></td>
                    <td><?= htmlspecialchars($p['fecha_fin']) ?></td>
                    <td><?= htmlspecialchars($p['estado']) ?></td>
                    <td><?= htmlspecialchars($p['dias_restantes']) ?> dias</td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>

    </body>
    </html>