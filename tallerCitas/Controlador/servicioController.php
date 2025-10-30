<?php
require_once "../Modelo/Servicio.php";
session_start();

// Validar que sea admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin') {
    header("Location: ../Vista/login.php");
    exit;
}

$servicio = new Servicio();

if (isset($_POST['accion']) && $_POST['accion'] == "agregar_servicio") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $duracion = $_POST['duracion'];

    if ($servicio->agregar($nombre, $descripcion, $duracion)) {
        header("Location: ../Vista/registrarServicio.php?mensaje=exito");
    } else {
        header("Location: ../Vista/registrarServicio.php?mensaje=error");
    }
    exit;
}
?>
