<?php
require_once "../Modelo/Contacto.php";
session_start();

$contacto = new Contacto();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["accion"])) {

    // 🔄 Cambiar estado del mensaje
    if ($_POST["accion"] == "cambiar_estado") {
        $id = $_POST["id"];
        $estadoActual = $_POST["estado"];
        $nuevoEstado = ($estadoActual == "pendiente") ? "resuelto" : "pendiente";

        if ($contacto->cambiarEstado($id, $nuevoEstado)) {
            header("Location: ../Vista/gestionMensajes.php?mensaje=estadoActualizado");
        } else {
            header("Location: ../Vista/gestionMensajes.php?mensaje=error");
        }
        exit;
    }
}
?>
