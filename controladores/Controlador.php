<?php
/* CONTROLADOR: recibe los formularios, valida y llama al modelo. */
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../modelos/Modelo.php';

class Controlador
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Modelo(db());
    }

    public function login()
    {
        if (!empty($_SESSION['usuario'])) {
            header('Location: index.php');
            exit;
        }

        $error = '';
        $tipoAcceso = isset($_POST['tipo_acceso']) ? $_POST['tipo_acceso'] : '';
        $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            if (!in_array($tipoAcceso, array('Administrador', 'Cliente'))) {
                $error = 'Selecciona si ingresarás como administrador o cliente.';
            } else {
                $datos = $this->modelo->iniciarSesion($usuario, $password, $tipoAcceso);

                if ($datos) {
                    session_regenerate_id(true);
                    unset($datos['password']);
                    $_SESSION['usuario'] = $datos;
                    header('Location: index.php');
                    exit;
                }

                $error = 'Los datos ingresados no corresponden al tipo de acceso seleccionado.';
            }
        }

        return array(
            'error' => $error,
            'tipoAcceso' => $tipoAcceso,
            'usuario' => $usuario
        );
    }

    public function panel()
    {
        if (empty($_SESSION['usuario'])) {
            header('Location: login.php');
            exit;
        }

        $rol = strtolower(trim($_SESSION['usuario']['rol']));

        if ($rol == 'cliente' || $rol == 'socio') {
            header('Location: cliente/index.php');
            exit;
        }

        if ($rol != 'administrador') {
            http_response_code(403);
            exit('Tu cuenta no tiene permiso para acceder a este panel.');
        }

        $modulos = array(
            array('Socios', 'socios/index.php', 'Registra, consulta y actualiza la información de los socios.'),
            array('Planes', 'planes/index.php', 'Administra los planes y sus precios.'),
            array('Membresías', 'membresias/index.php', 'Controla las membresías y sus fechas de vigencia.'),
            array('Asistencias', 'asistencias/index.php', 'Registra y consulta las asistencias del gimnasio.'),
            array('Pagos', 'pagos/index.php', 'Registra y revisa los pagos de las membresías.'),
            array('Rutinas', 'rutinas/index.php', 'Crea y administra las rutinas de entrenamiento.'),
            array('Asignación de rutinas', 'asignaciones/index.php', 'Asigna rutinas a los socios y controla su estado.'),
            array('Seguimiento físico', 'seguimiento/index.php', 'Consulta la evolución y las medidas físicas.'),
            array('Usuarios', 'usuarios/index.php', 'Crea cuentas y asigna tipos de acceso.'),
            array('Roles', 'roles/index.php', 'Administra los roles disponibles en el sistema.')
        );

        return array('modulos' => $modulos);
    }

    public function cliente()
    {
        if (empty($_SESSION['usuario'])) {
            header('Location: ../login.php');
            exit;
        }

        $rol = strtolower(trim($_SESSION['usuario']['rol']));
        if ($rol != 'cliente' && $rol != 'socio') {
            header('Location: ../index.php');
            exit;
        }

        $correo = trim($_SESSION['usuario']['correo']);
        $socio = false;
        $membresia = false;
        $asignaciones = array();
        $asistenciasMes = 0;
        $progreso = false;
        $mensaje = '';

        if (!empty($correo)) {
            $socio = $this->modelo->socioPorCorreo($correo);
        }

        if ($socio) {
            $id = $socio['id'];
            $membresia = $this->modelo->membresiaReciente($id);
            $asignaciones = $this->modelo->rutinasActivasCliente($id);
            $asistenciasMes = $this->modelo->asistenciasDelMes($id);
            $progreso = $this->modelo->ultimoProgreso($id);
        } else {
            $mensaje = 'Tu cuenta todavía no está vinculada a una ficha de socio. Comunícate con el administrador para verificar que el correo de tu cuenta sea el mismo que figura en tu registro de socio.';
        }

        return array(
            'socio' => $socio,
            'membresia' => $membresia,
            'asignaciones' => $asignaciones,
            'asistenciasMes' => $asistenciasMes,
            'progreso' => $progreso,
            'mensaje' => $mensaje
        );
    }

    public function usuarios()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
            $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            $rolId = isset($_POST['rol_id']) ? (int)$_POST['rol_id'] : 0;

            if ($nombre == '' || $usuario == '' || $password == '' || $rolId <= 0) {
                $mensaje = 'Completa los campos obligatorios.';
            } else {
                $nombreRol = $this->modelo->obtenerRol($rolId);

                if (!$nombreRol) {
                    $mensaje = 'Selecciona un rol válido.';
                } elseif (strtolower($nombreRol) == 'cliente' &&
                    (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL))) {
                    $mensaje = 'Para crear un cliente, ingresa un correo electrónico válido que coincida con su ficha de socio.';
                } elseif (strtolower($nombreRol) == 'cliente' &&
                    !$this->modelo->existeSocioCorreo($correo)) {
                    $mensaje = 'No existe un socio registrado con ese correo. Primero registra al socio o corrige su correo.';
                } else {
                    $datos = array(
                        'nombre' => $nombre,
                        'usuario' => $usuario,
                        'correo' => ($correo != '') ? $correo : null,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'rol_id' => $rolId
                    );

                    try {
                        $this->modelo->registrarUsuario($datos);
                        header('Location: index.php');
                        exit;
                    } catch (Exception $e) {
                        $mensaje = 'No se pudo registrar el usuario: ' . $e->getMessage();
                    }
                }
            }
        }

        return array(
            'mensaje' => $mensaje,
            'usuarios' => $this->modelo->consultarUsuarios(),
            'roles' => $this->modelo->consultarRoles()
        );
    }

    public function roles()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';

            if (empty($nombre)) {
                $mensaje = 'Ingresa el nombre del rol.';
            } else {
                try {
                    $this->modelo->registrarRol($nombre, $descripcion);
                    $mensaje = 'Rol registrado.';
                } catch (Exception $e) {
                    $mensaje = 'No se pudo registrar: ' . $e->getMessage();
                }
            }
        }

        return array('mensaje' => $mensaje, 'roles' => $this->modelo->consultarRoles());
    }

    public function socios()
    {
        requiereAdmin();
        $mensaje = '';
        $editar = false;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $accion = isset($_POST['accion']) ? $_POST['accion'] : '';

            if ($accion == 'guardar' || $accion == 'editar') {
                $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';
                $nombres = isset($_POST['nombres']) ? trim($_POST['nombres']) : '';
                $apellidos = isset($_POST['apellidos']) ? trim($_POST['apellidos']) : '';

                if (empty($dni) || empty($nombres) || empty($apellidos)) {
                    $mensaje = 'Completa los campos obligatorios.';
                } elseif (strlen($dni) != 8 || !preg_match('/^[0-9]{8}$/', $dni)) {
                    $mensaje = 'El DNI debe contener exactamente 8 dígitos.';
                } else {
                    $datos = array(
                        'id' => isset($_POST['id']) ? (int)$_POST['id'] : 0,
                        'dni' => $dni,
                        'nombres' => $nombres,
                        'apellidos' => $apellidos,
                        'telefono' => !empty($_POST['telefono']) ? trim($_POST['telefono']) : null,
                        'correo' => !empty($_POST['correo']) ? trim($_POST['correo']) : null,
                        'direccion' => !empty($_POST['direccion']) ? trim($_POST['direccion']) : null
                    );

                    try {
                        if ($accion == 'guardar') {
                            $this->modelo->registrarSocio($datos);
                            $mensaje = 'Socio registrado correctamente.';
                        } else {
                            $this->modelo->editarSocio($datos);
                            $mensaje = 'Socio actualizado correctamente.';
                        }
                    } catch (Exception $e) {
                        $mensaje = 'No se pudo completar la operación: ' . $e->getMessage();
                    }
                }
            } elseif ($accion == 'asistencia') {
                $dni = isset($_POST['dni_asistencia']) ? trim($_POST['dni_asistencia']) : '';
                $observacion = isset($_POST['observacion']) ? trim($_POST['observacion']) : '';

                if (strlen($dni) != 8 || !preg_match('/^[0-9]{8}$/', $dni)) {
                    $mensaje = 'Ingresa un DNI válido de 8 dígitos.';
                } else {
                    try {
                        $mensaje = $this->modelo->registrarAsistenciaDni($dni, $observacion);
                    } catch (Exception $e) {
                        $mensaje = 'No se pudo completar la operación: ' . $e->getMessage();
                    }
                }
            }
        }

        if (isset($_GET['editar_id'])) {
            $editar = $this->modelo->buscarSocio((int)$_GET['editar_id']);
        }

        $this->modelo->actualizarMembresiasVencidas();

        return array(
            'mensaje' => $mensaje,
            'editar' => $editar,
            'socios' => $this->modelo->consultarSocios(),
            'porVencer' => $this->modelo->consultarMembresiasPorVencer()
        );
    }

    public function planes()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $precio = isset($_POST['precio']) ? $_POST['precio'] : '';
            $dias = isset($_POST['duracion_dias']) ? $_POST['duracion_dias'] : '';
            $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';

            $precio = (float)$precio;
            $dias = (int)$dias;

            if ($nombre == '' || $precio < 0 || $dias < 1) {
                $mensaje = 'Complete los campos correctamente.';
            } else {
                try {
                    $this->modelo->registrarPlan(array(
                        'nombre' => $nombre,
                        'precio' => $precio,
                        'duracion_dias' => $dias,
                        'descripcion' => $descripcion
                    ));
                    $mensaje = 'Plan registrado correctamente.';
                } catch (Exception $e) {
                    $mensaje = 'No se pudo registrar el plan: ' . $e->getMessage();
                }
            }
        }

        return array('mensaje' => $mensaje, 'planes' => $this->modelo->consultarPlanes());
    }

    public function membresias()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $socio = isset($_POST['socio_id']) ? (int)$_POST['socio_id'] : 0;
            $plan = isset($_POST['plan_id']) ? (int)$_POST['plan_id'] : 0;
            $inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
            $fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';

            if ($socio <= 0 || $plan <= 0 || empty($inicio)) {
                $mensaje = 'Selecciona un socio, un plan y la fecha de inicio.';
            } else {
                try {
                    $datosPlan = $this->modelo->duracionPlan($plan);

                    if (!$datosPlan) {
                        $mensaje = 'Seleccione un plan válido.';
                    } else {
                        if ($fin == '') {
                            $fin = date('Y-m-d', strtotime($inicio . ' + ' . (int)$datosPlan['duracion_dias'] . ' days'));
                        }

                        if ($fin < $inicio) {
                            $mensaje = 'La fecha final no puede ser anterior al inicio.';
                        } else {
                            $this->modelo->registrarMembresia($socio, $plan, $inicio, $fin);
                            $mensaje = 'Membresía registrada correctamente.';
                        }
                    }
                } catch (Exception $e) {
                    $mensaje = 'No se pudo registrar: ' . $e->getMessage();
                }
            }
        }

        $this->modelo->actualizarMembresiasVencidas();

        return array(
            'mensaje' => $mensaje,
            'socios' => $this->modelo->consultarSociosSimples(),
            'planes' => $this->modelo->consultarPlanes(),
            'lista' => $this->modelo->consultarMembresias()
        );
    }

    public function asistencias()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = isset($_POST['socio_id']) ? (int)$_POST['socio_id'] : 0;
            $fecha = isset($_POST['fecha_hora']) ? $_POST['fecha_hora'] : '';
            $observacion = isset($_POST['observacion']) ? trim($_POST['observacion']) : '';

            if ($id <= 0 || empty($fecha)) {
                $mensaje = 'Selecciona un socio y una fecha.';
            } else {
                $membresia = $this->modelo->estadoMembresiaSocio($id);

                if (!$membresia || strtolower($membresia['estado']) != 'vigente' ||
                    $membresia['fecha_fin'] < date('Y-m-d')) {
                    $mensaje = 'El socio no tiene una membresía vigente.';
                } else {
                    try {
                        $fecha = str_replace('T', ' ', $fecha);
                        $this->modelo->registrarAsistencia($id, $fecha, $observacion);
                        $mensaje = 'Asistencia registrada correctamente.';
                    } catch (Exception $e) {
                        $mensaje = 'No se pudo registrar: ' . $e->getMessage();
                    }
                }
            }
        }

        return array(
            'mensaje' => $mensaje,
            'socios' => $this->modelo->consultarSociosSimples(),
            'lista' => $this->modelo->consultarAsistencias()
        );
    }

    public function pagos()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $membresia = isset($_POST['membresia_id']) ? (int)$_POST['membresia_id'] : 0;
            $fecha = isset($_POST['fecha']) ? $_POST['fecha'] : '';
            $monto = isset($_POST['monto']) ? $_POST['monto'] : '';
            $metodo = isset($_POST['metodo']) ? $_POST['metodo'] : '';
            $referencia = isset($_POST['referencia']) ? trim($_POST['referencia']) : '';

            if ($membresia <= 0 || empty($fecha) || $monto === '' || empty($metodo)) {
                $mensaje = 'Completa los campos obligatorios.';
            } elseif (filter_var($monto, FILTER_VALIDATE_FLOAT) === false || $monto < 0) {
                $mensaje = 'Ingresa un monto válido.';
            } elseif (!in_array($metodo, array('Efectivo', 'Yape', 'Tarjeta'))) {
                $mensaje = 'Selecciona un método de pago válido.';
            } elseif (!$this->modelo->existeMembresia($membresia)) {
                $mensaje = 'Membresía no encontrada.';
            } else {
                try {
                    $this->modelo->registrarPago(array(
                        'membresia_id' => $membresia,
                        'fecha' => $fecha,
                        'monto' => $monto,
                        'metodo' => $metodo,
                        'referencia' => $referencia
                    ));
                    $mensaje = 'Pago registrado correctamente.';
                } catch (Exception $e) {
                    $mensaje = 'No se pudo registrar: ' . $e->getMessage();
                }
            }
        }

        return array(
            'mensaje' => $mensaje,
            'membresias' => $this->modelo->consultarMembresiasPago(),
            'lista' => $this->modelo->consultarPagos()
        );
    }

    public function rutinas()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $accion = isset($_POST['accion']) ? $_POST['accion'] : '';
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $nivel = isset($_POST['nivel']) ? $_POST['nivel'] : '';
            $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';

            $datos = array(
                    'nombre' => $nombre,
                    'nivel' => $nivel,
                    'descripcion' => $descripcion,
                    'id' => isset($_POST['id']) ? (int)$_POST['id'] : 0
                );

            try {
                if ($accion == 'actualizar') {
                    $this->modelo->actualizarRutina($datos);
                    $mensaje = 'Rutina actualizada.';
                } else {
                    $this->modelo->registrarRutina($datos);
                    $mensaje = 'Rutina registrada.';
                }
            } catch (Exception $e) {
                $mensaje = 'No se pudo guardar: ' . $e->getMessage();
            }
        }

        return array('mensaje' => $mensaje, 'rutinas' => $this->modelo->consultarRutinas());
    }

    public function asignaciones()
    {
        requiereAdmin();
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $accion = isset($_POST['accion']) ? $_POST['accion'] : '';

            try {
                if ($accion == 'finalizar') {
                    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
                    $this->modelo->finalizarAsignacion($id);
                    $mensaje = 'Asignación finalizada.';
                } else {
                    $socio = isset($_POST['socio_id']) ? (int)$_POST['socio_id'] : 0;
                    $rutina = isset($_POST['rutina_id']) ? (int)$_POST['rutina_id'] : 0;
                    $inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
                    $fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';

                    if ($socio <= 0 || $rutina <= 0 || empty($inicio)) {
                        $mensaje = 'Completa los datos de la asignación.';
                    } elseif ($fin != '' && $fin < $inicio) {
                        $mensaje = 'La fecha final no puede ser anterior al inicio.';
                    } else {
                        if ($fin == '') {
                            $fin = null;
                        }
                        $this->modelo->registrarAsignacion($socio, $rutina, $inicio, $fin);
                        $mensaje = 'Rutina asignada correctamente.';
                    }
                }
            } catch (Exception $e) {
                $mensaje = 'No se pudo completar: ' . $e->getMessage();
            }
        }

        $datos = $this->modelo->consultarDatosAsignacion();

        return array(
            'mensaje' => $mensaje,
            'socios' => $datos['socios'],
            'rutinas' => $datos['rutinas'],
            'lista' => $this->modelo->consultarAsignaciones()
        );
    }

    public function seguimiento()
    {
        requiereAdmin();
        $mensaje = '';
        $socioId = isset($_REQUEST['socio_id']) ? (int)$_REQUEST['socio_id'] : 0;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $accion = isset($_POST['accion']) ? $_POST['accion'] : 'medida';

            if ($accion == 'rutina') {
                $socioId = isset($_POST['socio_id']) ? (int)$_POST['socio_id'] : 0;
                $rutinaId = isset($_POST['rutina_id']) ? (int)$_POST['rutina_id'] : 0;
                $inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : '';
                $fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : '';

                if ($socioId <= 0 || $rutinaId <= 0 || empty($inicio)) {
                    $mensaje = 'Completa los datos para asignar la rutina.';
                } elseif ($fin != '' && $fin < $inicio) {
                    $mensaje = 'La fecha final no puede ser anterior al inicio.';
                } else {
                    $plan = $this->modelo->consultarPlanVigente($socioId);

                    if (!$plan) {
                        $mensaje = 'El socio no tiene una membresía vigente.';
                    } else {
                        $rutina = $this->modelo->consultarNivelRutina($rutinaId);

                        if (!$rutina) {
                            $mensaje = 'Rutina no encontrada.';
                        } else {
                            $nombrePlan = strtolower($plan['nombre']);
                            $nivel = strtolower($rutina['nivel']);

                            if ($nombrePlan == 'básico') {
                                $permitidos = array('básico');
                            } elseif ($nombrePlan == 'estándar') {
                                $permitidos = array('básico', 'intermedio');
                            } else {
                                $permitidos = array('básico', 'intermedio', 'avanzado');
                            }

                            if (!in_array($nivel, $permitidos)) {
                                $mensaje = 'El nivel de esta rutina no está incluido en el plan del socio.';
                            } else {
                                try {
                                    if ($fin == '') {
                                        $fin = null;
                                    }
                                    $this->modelo->asignarRutinaSegunPlan($socioId, $rutinaId, $inicio, $fin);
                                    $mensaje = 'Rutina asignada correctamente.';
                                } catch (Exception $e) {
                                    $mensaje = 'No se pudo completar: ' . $e->getMessage();
                                }
                            }
                        }
                    }
                }
            } else {
                $peso = isset($_POST['peso']) ? $_POST['peso'] : '';
                $altura = isset($_POST['altura']) ? $_POST['altura'] : '';

                try {
                    $this->modelo->guardarMedida(array(
                        'socio_id' => $socioId,
                        'peso' => $peso,
                        'altura' => $altura,
                        'cintura' => (isset($_POST['cintura']) && $_POST['cintura'] !== '') ? $_POST['cintura'] : null,
                        'pecho' => (isset($_POST['pecho']) && $_POST['pecho'] !== '') ? $_POST['pecho'] : null,
                        'observaciones' => isset($_POST['observaciones']) ? trim($_POST['observaciones']) : ''
                    ));
                    $mensaje = 'Medidas guardadas correctamente.';
                } catch (Exception $e) {
                    $mensaje = 'No se pudo completar: ' . $e->getMessage();
                }
            }
        }

        $socios = $this->modelo->consultarSociosSimples();
        $medidas = array();
        $rutinasDisponibles = array();
        $rutinaActiva = false;
        $ejercicios = array();

        if ($socioId > 0) {
            $medidas = $this->modelo->consultarMedidas($socioId);
            $plan = $this->modelo->consultarPlanVigente($socioId);

            if ($plan) {
                $rutinasDisponibles = $this->modelo->consultarRutinasPorPlan($plan['nombre']);
            }

            $rutinaActiva = $this->modelo->consultarRutinaActiva($socioId);

            if ($rutinaActiva) {
                $ejercicios = $this->modelo->consultarEjerciciosRutina($rutinaActiva['id']);
            }
        }

        return array(
            'mensaje' => $mensaje,
            'socioId' => $socioId,
            'socios' => $socios,
            'medidas' => $medidas,
            'rutinasDisponibles' => $rutinasDisponibles,
            'rutinaActiva' => $rutinaActiva,
            'ejercicios' => $ejercicios
        );
    }
}
