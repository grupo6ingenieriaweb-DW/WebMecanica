<?php
session_start();
require_once "../Modelo/Usuario.php";

// 🔹 Verificar que haya sesión iniciada y sea admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin') {
    header("Location: login.php");
    exit;
}

$usuario = new Usuario();
$usuarios = $usuario->obtenerUsuarios();

// Capturar mensaje si existe
$mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Usuarios - Admin</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #4b6cb7, #182848);
    color: #333;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 1000px;
    margin: 50px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
h2 {
    text-align: center;
    color: #222;
}

/* 🔹 MENÚ SUPERIOR */
.navbar {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(6px);
    display: flex;
    justify-content: center;
    gap: 20px;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.navbar a {
    text-decoration: none;
    background-color: #00c6ff;
    color: white;
    padding: 10px 15px;
    border-radius: 6px;
    transition: 0.3s;
}
.navbar a:hover {
    background-color: #0072ff;
}
.logout-btn {
    background-color: #c53030;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.logout-btn:hover {
    background-color: #9b2c2c;
}

/* 🔹 TABLA DE USUARIOS */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: center;
}
th {
    background-color: #f4f4f4;
}
button {
    cursor: pointer;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 5px 10px;
    transition: 0.3s;
}
button:hover {
    background-color: #0056b3;
}

/* 🔹 MENSAJES */
.mensaje {
    text-align: center;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    font-weight: bold;
}
.exito {
    background-color: #d4edda;
    color: #155724;
}
.error {
    background-color: #f8d7da;
    color: #721c24;
}
.habilitado {
    color: #28a745;
    font-weight: bold;
}
.inhabilitado {
    color: #dc3545;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="container">

    <!-- 🔹 MENÚ DE NAVEGACIÓN -->
    <div class="navbar">
        <a href="menuAdmin.php">🏠 Menú Principal</a>
        <a href="gestionUsuarios.php">👤 Gestión de Usuarios</a>
        <a href="gestionCitas.php">📅 Gestión de Citas</a>
        <a href="gestionMensajes.php">💬 Mensajes Enviados</a>
        <form action="logout.php" method="POST" style="display:inline;">
            <button type="submit" class="logout-btn">🚪 Cerrar sesión</button>
        </form>
    </div>

    <h2>Gestión de Usuarios - Administrador</h2>

    <!-- 🔔 Mostrar mensaje -->
    <?php if ($mensaje == "estadoActualizado"): ?>
        <div class="mensaje exito">✅ Estado actualizado correctamente.</div>
    <?php elseif ($mensaje == "errorEstado"): ?>
        <div class="mensaje error">❌ No se pudo cambiar el estado.</div>
    <?php endif; ?>

    <!-- 🔹 TABLA DE USUARIOS -->
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['id']) ?></td>
            <td><?= htmlspecialchars($u['nombre']) ?></td>
            <td><?= htmlspecialchars($u['correo']) ?></td>
            <td><?= htmlspecialchars($u['telefono']) ?></td>
            <td><?= ucfirst(htmlspecialchars($u['rol'])) ?></td>
            <td class="<?= $u['estado'] == 'habilitado' ? 'habilitado' : 'inhabilitado' ?>">
                <?= ucfirst(htmlspecialchars($u['estado'])) ?>
            </td>
            <td>
                <form action="../Controlador/usuarioController.php" method="POST" style="display:inline;">
                    <input type="hidden" name="accion" value="cambiar_estado">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($u['id']) ?>">
                    <input type="hidden" name="estado" value="<?= $u['estado'] == 'habilitado' ? 'inhabilitado' : 'habilitado' ?>">
                    <button type="submit">
                        <?= $u['estado'] == 'habilitado' ? 'Inhabilitar' : 'Habilitar' ?>
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>
</body>
</html>
