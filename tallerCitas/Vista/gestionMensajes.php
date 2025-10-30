<?php
session_start();
require_once "../Modelo/Contacto.php";

// 🔹 Verificar sesión de administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin') {
    header("Location: login.php");
    exit;
}

$contacto = new Contacto();
$mensajes = $contacto->listarMensajes();
$mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Mensajes - Admin</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #4b6cb7, #182848);
    color: #333;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 1100px;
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
}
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

/* 🔹 BOTONES ESTILO BARRA SUPERIOR */
button, .navbar a, .navbar form button {
    background-color: #00c6ff;
    color: white;
    cursor: pointer;
    border: none;
    border-radius: 6px;
    padding: 8px 15px;
    transition: 0.3s;
}
button:hover, .navbar a:hover, .navbar form button:hover {
    background-color: #0072ff;
}

.mensaje {
    text-align: center;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    font-weight: bold;
}
.exito { background-color: #d4edda; color: #155724; }
.error { background-color: #f8d7da; color: #721c24; }
</style>
</head>
<body>

<div class="container">

    <div class="navbar">
        <a href="menuAdmin.php">🏠 Menú Principal</a>
        <a href="gestionUsuarios.php">👤 Gestión de Usuarios</a>
        <a href="gestionCitas.php">📅 Gestión de Citas</a>
        <a href="gestionMensajes.php">💬 Mensajes Enviados</a>
        <form action="logout.php" method="POST" style="display:inline;">
            <button type="submit">🚪 Cerrar sesión</button>
        </form>
    </div>

    <h2>📨 Gestión de Mensajes</h2>

    <?php if ($mensaje == "estadoActualizado"): ?>
        <div class="mensaje exito">✅ Estado actualizado correctamente.</div>
    <?php elseif ($mensaje == "error"): ?>
        <div class="mensaje error">❌ Error al actualizar el estado.</div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Correo</th>
            <th>Asunto</th>
            <th>Mensaje</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>

        <?php foreach ($mensajes as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['id']) ?></td>
            <td><?= htmlspecialchars($m['cliente_nombre']) ?></td>
            <td><?= htmlspecialchars($m['correo']) ?></td>
            <td><?= htmlspecialchars($m['asunto']) ?></td>
            <td><?= htmlspecialchars($m['mensaje']) ?></td>
            <td><?= htmlspecialchars($m['fecha']) ?></td>
            <td><?= ucfirst(htmlspecialchars($m['estado'])) ?></td>
            <td>
                <form action="../Controlador/contactoController.php" method="POST">
                    <input type="hidden" name="accion" value="cambiar_estado">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($m['id']) ?>">
                    <input type="hidden" name="estado" value="<?= htmlspecialchars($m['estado']) ?>">
                    <button type="submit">
                        <?= $m['estado'] == 'pendiente' ? 'Marcar como Resuelto' : 'Marcar como Pendiente' ?>
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>
</body>
</html>
