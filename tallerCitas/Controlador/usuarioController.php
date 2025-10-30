<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../Modelo/Usuario.php";
session_start();

if (isset($_POST['accion'])) {

    $usuario = new Usuario();

    /* ============ REGISTRAR ============ */
    if ($_POST['accion'] == "registrar") {
        $nombre = trim($_POST['nombre']);
        $correo = trim($_POST['correo']);
        $telefono = trim($_POST['telefono']);
        $password = trim($_POST['password']);

        if (empty($nombre) || empty($correo) || empty($telefono) || empty($password)) {
            header("Location: ../Vista/registrarUsuario.php?mensaje=camposVacios");
            exit;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($usuario->registrar($nombre, $correo, $telefono, $passwordHash, 'cliente')) {
            header("Location: ../Vista/registrarUsuario.php?mensaje=exito");
        } else {
            header("Location: ../Vista/registrarUsuario.php?mensaje=error");
        }
        exit;
    }

    /* ============ LOGIN ============ */
    if ($_POST['accion'] == "login") {
        $correo = trim($_POST['correo']);
        $password = trim($_POST['password']);

        $user = $usuario->login($correo);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['usuario'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'rol' => $user['rol']
            ];

            if ($user['rol'] == 'admin') {
                header("Location: ../Vista/menuAdmin.php");
            } else {
                header("Location: ../Vista/menuCliente.php");
            }
        } else {
            header("Location: ../Vista/login.php?mensaje=errorLogin");
        }
        exit;
    }

    /* ============ CAMBIAR ESTADO ============ */
    if ($_POST['accion'] == "cambiar_estado") {
        $id = $_POST['id'];
        $estado = $_POST['estado'];

        if ($usuario->cambiarEstado($id, $estado)) {
            header("Location: ../Vista/gestionUsuarios.php?mensaje=estadoActualizado");
        } else {
            header("Location: ../Vista/gestionUsuarios.php?mensaje=errorEstado");
        }
        exit;
    }
}
?>
