<?php
require_once "../Modelo/Cita.php";
require_once "../Modelo/Vehiculo.php";
session_start();

// ✅ Verificar que haya sesión iniciada
if (!isset($_SESSION['usuario'])) {
    header("Location: ../Vista/login.php");
    exit;
}

// Instancias de los modelos
$cita = new Cita();
$vehiculo = new Vehiculo();

if (isset($_POST['accion'])) {

    /* ==============================
       REGISTRAR CITA (solo cliente)
    ============================== */
    if ($_POST['accion'] == "registrar_cita") {
        if ($_SESSION['usuario']['rol'] != 'cliente') {
            header("Location: ../Vista/login.php");
            exit;
        }

        $id_usuario = $_SESSION['usuario']['id'];
        $id_servicio = $_POST['id_servicio'];
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];

        // Datos del vehículo
        $marca = trim($_POST['marca']);
        $modelo = trim($_POST['modelo']);
        $tipo_vehiculo = trim($_POST['tipo_vehiculo']);
        $color = trim($_POST['color']);
        $matricula = trim($_POST['matricula']);

        // Validación básica
        if (
            empty($id_servicio) || empty($fecha) || empty($hora) ||
            empty($marca) || empty($modelo) || empty($tipo_vehiculo) || empty($matricula)
        ) {
            header("Location: ../Vista/solicitarCita.php?mensaje=error");
            exit;
        }

        // Verificar si el horario está disponible
        if ($cita->existeHorarioOcupado($fecha, $hora)) {
            header("Location: ../Vista/solicitarCita.php?mensaje=ocupado");
            exit;
        }

        // Registrar vehículo (si no existe)
        $id_vehiculo = $vehiculo->registrarSiNoExiste(
            $id_usuario,
            $marca,
            $modelo,
            $tipo_vehiculo,
            $color,
            $matricula
        );

        if (!$id_vehiculo) {
            header("Location: ../Vista/solicitarCita.php?mensaje=error");
            exit;
        }

        // Registrar cita
        if ($cita->registrar($id_usuario, $id_servicio, $id_vehiculo, $fecha, $hora)) {
            header("Location: ../Vista/solicitarCita.php?mensaje=exito");
        } else {
            header("Location: ../Vista/solicitarCita.php?mensaje=error");
        }
        exit;
    }

    /* ==============================
       ACTUALIZAR ESTADO DE CITA (solo admin)
    ============================== */
    if ($_POST['accion'] == "actualizar_estado") {
        if ($_SESSION['usuario']['rol'] != 'admin') {
            header("Location: ../Vista/login.php");
            exit;
        }

        $id_cita = $_POST['id'];
        $nuevo_estado = $_POST['estado'];

        // Validar que el estado sea uno permitido
        $estados_validos = ['pendiente','realizada','cancelada','eliminada'];
        if(!in_array($nuevo_estado, $estados_validos)){
            header("Location: ../Vista/gestionCitas.php?mensaje=error");
            exit;
        }

        if ($cita->cambiarEstado($id_cita, $nuevo_estado)) {
            header("Location: ../Vista/gestionCitas.php?mensaje=actualizado");
        } else {
            header("Location: ../Vista/gestionCitas.php?mensaje=error");
        }
        exit;
    }

    /* ==============================
       CANCELAR CITA (solo cliente)
    ============================== */
    if ($_POST['accion'] == "cancelar_cita") {
        if ($_SESSION['usuario']['rol'] != 'cliente') {
            header("Location: ../Vista/login.php");
            exit;
        }

        $id_cita = $_POST['id'];
        if ($cita->cambiarEstado($id_cita, 'cancelada')) {
            header("Location: ../Vista/historialCitas.php?mensaje=cancelada");
        } else {
            header("Location: ../Vista/historialCitas.php?mensaje=error");
        }
        exit;
    }
}
?>
