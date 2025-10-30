<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once "../Modelo/Cita.php";
$cita = new Cita();
$historial = $cita->obtenerPorUsuario($_SESSION['usuario']['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Historial de Citas</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #4b6cb7, #182848);
    color: #fff;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
}
.menu {
    text-align:center;
    margin-bottom:20px;
}
.menu a {
    margin:0 10px;
    text-decoration:none;
    color:#00c6ff;
    font-weight:bold;
}
.container {
    max-width: 1000px;
    margin: 0 auto;
    background: rgba(255,255,255,0.1);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(255,255,255,0.2);
}
h2 { text-align:center; margin-bottom:20px; }
table {
    border-collapse: collapse;
    width: 100%;
}
th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}
th { background-color: #00c6ff; color: #fff; }
tr:nth-child(even) { background-color: rgba(255,255,255,0.05); }
</style>
</head>
<body>

<div class="menu">
    <a href="solicitarCita.php">📅 Solicitar Cita</a>
    <a href="historialCitas.php">📝 Historial de Citas</a>
    <a href="contacto.php">✉️ Contacto / Soporte</a>
    <a href="logout.php" style="color:red;">🚪 Cerrar Sesión</a>
</div>

<div class="container">
    <h2>Historial de Citas</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Servicio</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($historial as $h): ?>
        <tr>
            <td><?= $h['id'] ?></td>
            <td><?= htmlspecialchars($h['servicio']) ?></td>
            <td><?= $h['fecha'] ?></td>
            <td><?= $h['hora'] ?></td>
            <td><?= ucfirst($h['estado']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
