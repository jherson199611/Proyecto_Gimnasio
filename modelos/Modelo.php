<?php
/* MODELO: contiene las consultas y operaciones de la base de datos. */
class Modelo
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }

    /* USUARIOS Y ACCESO */
    public function iniciarSesion($usuario, $password, $tipoAcceso)
    {
        if (strtolower($tipoAcceso) == 'cliente') {
            $sql = "SELECT u.*, r.nombre AS rol
                    FROM usuarios u
                    INNER JOIN roles r ON r.id = u.rol_id
                    WHERE u.usuario = ? AND u.estado = 1
                    AND LOWER(r.nombre) IN ('cliente', 'socio')
                    LIMIT 1";
            $consulta = $this->db->prepare($sql);
            $consulta->execute(array($usuario));
        } else {
            $sql = "SELECT u.*, r.nombre AS rol
                    FROM usuarios u
                    INNER JOIN roles r ON r.id = u.rol_id
                    WHERE u.usuario = ? AND u.estado = 1
                    AND LOWER(r.nombre) = LOWER(?)
                    LIMIT 1";
            $consulta = $this->db->prepare($sql);
            $consulta->execute(array($usuario, $tipoAcceso));
        }

        $datos = $consulta->fetch();

        if ($datos && password_verify($password, $datos['password'])) {
            return $datos;
        }

        return false;
    }

    public function registrarUsuario($datos)
    {
        $sql = "INSERT INTO usuarios(nombre, usuario, correo, password, rol_id)
                VALUES(?, ?, ?, ?, ?)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array(
            $datos['nombre'],
            $datos['usuario'],
            $datos['correo'],
            $datos['password'],
            $datos['rol_id']
        ));
    }

    public function consultarUsuarios()
    {
        $sql = "SELECT u.id, u.nombre, u.usuario, u.correo, u.estado,
                       r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r ON r.id = u.rol_id
                ORDER BY u.id";
        return $this->db->query($sql)->fetchAll();
    }

    public function consultarRoles()
    {
        return $this->db->query("SELECT * FROM roles ORDER BY nombre")->fetchAll();
    }

    public function obtenerRol($id)
    {
        $consulta = $this->db->prepare("SELECT nombre FROM roles WHERE id = ?");
        $consulta->execute(array($id));
        return $consulta->fetchColumn();
    }

    public function existeSocioCorreo($correo)
    {
        $consulta = $this->db->prepare("SELECT id FROM socios WHERE correo = ? LIMIT 1");
        $consulta->execute(array($correo));
        return $consulta->fetch();
    }

    public function registrarRol($nombre, $descripcion)
    {
        $consulta = $this->db->prepare("INSERT INTO roles(nombre, descripcion) VALUES(?, ?)");
        return $consulta->execute(array($nombre, $descripcion));
    }

    /* SOCIOS */
    public function registrarSocio($datos)
    {
        $sql = "INSERT INTO socios(dni, nombres, apellidos, telefono, correo, direccion, fecha_registro)
                VALUES(?, ?, ?, ?, ?, ?, CURDATE())";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array(
            $datos['dni'], $datos['nombres'], $datos['apellidos'],
            $datos['telefono'], $datos['correo'], $datos['direccion']
        ));
    }

    public function editarSocio($datos)
    {
        $sql = "UPDATE socios
                SET dni = ?, nombres = ?, apellidos = ?, telefono = ?, correo = ?, direccion = ?
                WHERE id = ?";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array(
            $datos['dni'], $datos['nombres'], $datos['apellidos'],
            $datos['telefono'], $datos['correo'], $datos['direccion'], $datos['id']
        ));
    }

    public function buscarSocio($id)
    {
        $consulta = $this->db->prepare("SELECT * FROM socios WHERE id = ?");
        $consulta->execute(array($id));
        return $consulta->fetch();
    }

    public function consultarSocios()
    {
        $sql = "SELECT s.*, p.nombre AS nombre_plan, m.estado AS estado_membresia
                FROM socios s
                LEFT JOIN membresias m ON m.id = (
                    SELECT MAX(id) FROM membresias WHERE socio_id = s.id
                )
                LEFT JOIN planes p ON p.id = m.plan_id
                ORDER BY s.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function consultarSociosSimples()
    {
        return $this->db->query("SELECT id, dni, nombres, apellidos FROM socios ORDER BY apellidos")->fetchAll();
    }

    public function registrarAsistenciaDni($dni, $observacion)
    {
        $sql = "SELECT s.id, s.nombres, s.apellidos, m.estado, m.fecha_fin
                FROM socios s
                INNER JOIN membresias m ON m.socio_id = s.id
                WHERE s.dni = ?
                ORDER BY m.id DESC LIMIT 1";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($dni));
        $socio = $consulta->fetch();

        if (!$socio) {
            return 'El socio no existe o no tiene membresía.';
        }

        if (strtolower($socio['estado']) != 'vigente' || $socio['fecha_fin'] < date('Y-m-d')) {
            return 'Acceso denegado: membresía vencida o no vigente.';
        }

        $consulta = $this->db->prepare(
            "INSERT INTO asistencias(socio_id, fecha_hora, observacion) VALUES(?, NOW(), ?)"
        );
        $consulta->execute(array($socio['id'], $observacion));

        return 'Asistencia registrada: ' . $socio['nombres'] . ' ' . $socio['apellidos'];
    }

    public function actualizarMembresiasVencidas()
    {
        $sql = "UPDATE membresias SET estado = 'Vencida'
                WHERE fecha_fin < CURDATE() AND LOWER(estado) = 'vigente'";
        return $this->db->exec($sql);
    }

    public function consultarMembresiasPorVencer()
    {
        $sql = "SELECT s.dni, s.nombres, s.apellidos, p.nombre AS plan,
                       m.fecha_fin, m.estado,
                       DATEDIFF(m.fecha_fin, CURDATE()) AS dias_restantes
                FROM membresias m
                INNER JOIN socios s ON s.id = m.socio_id
                INNER JOIN planes p ON p.id = m.plan_id
                WHERE LOWER(m.estado) = 'vencida'
                   OR (LOWER(m.estado) = 'vigente' AND DATEDIFF(m.fecha_fin, CURDATE()) <= 5)
                ORDER BY m.fecha_fin";
        return $this->db->query($sql)->fetchAll();
    }

    /* PLANES */
    public function registrarPlan($datos)
    {
        $sql = "INSERT INTO planes(nombre, precio, duracion_dias, descripcion)
                VALUES(?, ?, ?, ?)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array(
            $datos['nombre'], $datos['precio'], $datos['duracion_dias'], $datos['descripcion']
        ));
    }

    public function consultarPlanes()
    {
        return $this->db->query("SELECT * FROM planes ORDER BY id")->fetchAll();
    }

    /* MEMBRESIAS */
    public function duracionPlan($id)
    {
        $consulta = $this->db->prepare("SELECT duracion_dias FROM planes WHERE id = ?");
        $consulta->execute(array($id));
        return $consulta->fetch();
    }

    public function registrarMembresia($socio, $plan, $inicio, $fin)
    {
        $sql = "INSERT INTO membresias(socio_id, plan_id, fecha_inicio, fecha_fin, estado)
                VALUES(?, ?, ?, ?, 'Vigente')";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array($socio, $plan, $inicio, $fin));
    }

    public function consultarMembresias()
    {
        $sql = "SELECT m.*, s.dni, s.nombres, s.apellidos,
                       p.nombre AS plan, p.precio
                FROM membresias m
                INNER JOIN socios s ON s.id = m.socio_id
                INNER JOIN planes p ON p.id = m.plan_id
                ORDER BY m.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /* ASISTENCIAS */
    public function estadoMembresiaSocio($id)
    {
        $sql = "SELECT estado, fecha_fin FROM membresias
                WHERE socio_id = ? ORDER BY id DESC LIMIT 1";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($id));
        return $consulta->fetch();
    }

    public function registrarAsistencia($id, $fecha, $observacion)
    {
        $sql = "INSERT INTO asistencias(socio_id, fecha_hora, observacion) VALUES(?, ?, ?)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array($id, $fecha, $observacion));
    }

    public function consultarAsistencias()
    {
        $sql = "SELECT a.*, s.dni, s.nombres, s.apellidos
                FROM asistencias a
                INNER JOIN socios s ON s.id = a.socio_id
                ORDER BY a.fecha_hora DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /* PAGOS */
    public function existeMembresia($id)
    {
        $consulta = $this->db->prepare("SELECT id FROM membresias WHERE id = ?");
        $consulta->execute(array($id));
        return $consulta->fetch();
    }

    public function registrarPago($datos)
    {
        $sql = "INSERT INTO pagos(membresia_id, fecha, monto, metodo, referencia)
                VALUES(?, ?, ?, ?, ?)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array(
            $datos['membresia_id'], $datos['fecha'], $datos['monto'],
            $datos['metodo'], $datos['referencia']
        ));
    }

    public function consultarMembresiasPago()
    {
        $sql = "SELECT m.id, s.dni, s.nombres, s.apellidos, p.nombre AS plan
                FROM membresias m
                INNER JOIN socios s ON s.id = m.socio_id
                INNER JOIN planes p ON p.id = m.plan_id
                ORDER BY m.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function consultarPagos()
    {
        $sql = "SELECT pg.*, s.dni, s.nombres, s.apellidos
                FROM pagos pg
                INNER JOIN membresias m ON m.id = pg.membresia_id
                INNER JOIN socios s ON s.id = m.socio_id
                ORDER BY pg.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /* RUTINAS */
    public function registrarRutina($datos)
    {
        $sql = "INSERT INTO rutinas(nombre, nivel, descripcion) VALUES(?, ?, ?)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array($datos['nombre'], $datos['nivel'], $datos['descripcion']));
    }

    public function actualizarRutina($datos)
    {
        $sql = "UPDATE rutinas SET nombre = ?, nivel = ?, descripcion = ? WHERE id = ?";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array(
            $datos['nombre'], $datos['nivel'], $datos['descripcion'], $datos['id']
        ));
    }

    public function consultarRutinas()
    {
        return $this->db->query("SELECT * FROM rutinas ORDER BY id DESC")->fetchAll();
    }

    /* ASIGNACIONES DE RUTINAS */
    public function consultarDatosAsignacion()
    {
        $socios = $this->db->query(
            "SELECT id, nombres, apellidos, dni FROM socios ORDER BY apellidos"
        )->fetchAll();
        $rutinas = $this->db->query(
            "SELECT id, nombre, nivel FROM rutinas ORDER BY nombre"
        )->fetchAll();

        return array('socios' => $socios, 'rutinas' => $rutinas);
    }

    public function registrarAsignacion($socio, $rutina, $inicio, $fin)
    {
        $sql = "INSERT INTO asignaciones_rutina(socio_id, rutina_id, fecha_inicio, fecha_fin, estado)
                VALUES(?, ?, ?, ?, 'Activa')";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array($socio, $rutina, $inicio, $fin));
    }

    public function finalizarAsignacion($id)
    {
        $sql = "UPDATE asignaciones_rutina
                SET estado = 'Finalizada', fecha_fin = CURDATE()
                WHERE id = ? AND LOWER(estado) = 'activa'";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array($id));
    }

    public function consultarAsignaciones()
    {
        $sql = "SELECT ar.*, s.dni, s.nombres, s.apellidos, r.nombre AS rutina
                FROM asignaciones_rutina ar
                INNER JOIN socios s ON s.id = ar.socio_id
                INNER JOIN rutinas r ON r.id = ar.rutina_id
                ORDER BY ar.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /* SEGUIMIENTO FISICO */
    public function guardarMedida($datos)
    {
        $sql = "INSERT INTO seguimiento_progreso
                (socio_id, fecha, peso, altura, cintura, pecho, observaciones)
                VALUES(?, CURDATE(), ?, ?, ?, ?, ?)";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array(
            $datos['socio_id'], $datos['peso'], $datos['altura'],
            $datos['cintura'], $datos['pecho'], $datos['observaciones']
        ));
    }

    public function consultarMedidas($socioId)
    {
        $consulta = $this->db->prepare(
            "SELECT * FROM seguimiento_progreso WHERE socio_id = ? ORDER BY fecha DESC, id DESC"
        );
        $consulta->execute(array($socioId));
        return $consulta->fetchAll();
    }

    public function consultarPlanVigente($socioId)
    {
        $sql = "SELECT p.nombre
                FROM membresias m
                INNER JOIN planes p ON p.id = m.plan_id
                WHERE m.socio_id = ? AND LOWER(m.estado) = 'vigente'
                AND m.fecha_fin >= CURDATE()
                ORDER BY m.id DESC LIMIT 1";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($socioId));
        return $consulta->fetch();
    }

    public function consultarRutinasPorPlan($nombrePlan)
    {
        $nombrePlan = strtolower($nombrePlan);

        if ($nombrePlan == 'básico') {
            $niveles = array('Básico');
        } elseif ($nombrePlan == 'estándar') {
            $niveles = array('Básico', 'Intermedio');
        } else {
            $niveles = array('Básico', 'Intermedio', 'Avanzado');
        }

        $marcas = implode(',', array_fill(0, count($niveles), '?'));
        $sql = "SELECT * FROM rutinas WHERE nivel IN ($marcas) ORDER BY nombre";
        $consulta = $this->db->prepare($sql);
        $consulta->execute($niveles);
        return $consulta->fetchAll();
    }

    public function consultarNivelRutina($rutinaId)
    {
        $consulta = $this->db->prepare("SELECT nivel FROM rutinas WHERE id = ?");
        $consulta->execute(array($rutinaId));
        return $consulta->fetch();
    }

    public function finalizarRutinasSocio($socioId)
    {
        $sql = "UPDATE asignaciones_rutina SET estado = 'Finalizada'
                WHERE socio_id = ? AND LOWER(estado) = 'activa'";
        $consulta = $this->db->prepare($sql);
        return $consulta->execute(array($socioId));
    }

    public function asignarRutinaSegunPlan($socioId, $rutinaId, $inicio, $fin)
    {
        $this->db->beginTransaction();

        try {
            $this->finalizarRutinasSocio($socioId);
            $sql = "INSERT INTO asignaciones_rutina
                    (socio_id, rutina_id, fecha_inicio, fecha_fin, estado)
                    VALUES(?, ?, ?, ?, 'Activa')";
            $consulta = $this->db->prepare($sql);
            $consulta->execute(array($socioId, $rutinaId, $inicio, $fin));
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function consultarRutinaActiva($socioId)
    {
        $sql = "SELECT ar.id, ar.fecha_inicio, ar.fecha_fin,
                       r.nombre AS rutina, r.nivel, r.descripcion
                FROM asignaciones_rutina ar
                INNER JOIN rutinas r ON r.id = ar.rutina_id
                WHERE ar.socio_id = ? AND LOWER(ar.estado) = 'activa'
                ORDER BY ar.id DESC LIMIT 1";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($socioId));
        return $consulta->fetch();
    }

    public function consultarEjerciciosRutina($asignacionId)
    {
        $sql = "SELECT e.nombre AS ejercicio, e.musculo,
                       dr.series, dr.repeticiones, dr.descanso_seg
                FROM detalle_rutina dr
                INNER JOIN ejercicios e ON e.id = dr.ejercicio_id
                WHERE dr.rutina_id = (
                    SELECT rutina_id FROM asignaciones_rutina WHERE id = ?
                )";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($asignacionId));
        return $consulta->fetchAll();
    }

    /* ESPACIO DEL CLIENTE */
    public function socioPorCorreo($correo)
    {
        $consulta = $this->db->prepare(
            "SELECT * FROM socios WHERE correo = ? ORDER BY id DESC LIMIT 1"
        );
        $consulta->execute(array($correo));
        return $consulta->fetch();
    }

    public function membresiaReciente($socioId)
    {
        $sql = "SELECT m.*, p.nombre AS plan, p.precio
                FROM membresias m
                INNER JOIN planes p ON p.id = m.plan_id
                WHERE m.socio_id = ? ORDER BY m.id DESC LIMIT 1";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($socioId));
        return $consulta->fetch();
    }

    public function rutinasActivasCliente($socioId)
    {
        $sql = "SELECT ar.*, r.nombre AS rutina, r.nivel, r.descripcion
                FROM asignaciones_rutina ar
                INNER JOIN rutinas r ON r.id = ar.rutina_id
                WHERE ar.socio_id = ? AND ar.estado = 'Activa'
                ORDER BY ar.fecha_inicio DESC";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($socioId));
        return $consulta->fetchAll();
    }

    public function asistenciasDelMes($socioId)
    {
        $sql = "SELECT COUNT(*) FROM asistencias
                WHERE socio_id = ? AND MONTH(fecha_hora) = MONTH(CURDATE())
                AND YEAR(fecha_hora) = YEAR(CURDATE())";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($socioId));
        return (int)$consulta->fetchColumn();
    }

    public function ultimoProgreso($socioId)
    {
        $sql = "SELECT * FROM seguimiento_progreso
                WHERE socio_id = ? ORDER BY fecha DESC, id DESC LIMIT 1";
        $consulta = $this->db->prepare($sql);
        $consulta->execute(array($socioId));
        return $consulta->fetch();
    }
}
