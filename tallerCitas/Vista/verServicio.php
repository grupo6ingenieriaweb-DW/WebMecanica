<?php
session_start();
require_once "../Modelo/Servicio.php";

$servicio = new Servicio();
$servicios = $servicio->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Servicios Disponibles</title>
<style>
body { font-family: Arial, sans-serif; background-color: #eef2f3; padding: 20px; }
table { border-collapse: collapse; width: 80%; margin: auto; }
th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
th { background-color: #2b6cb0; color: white; }
</style>
</head>
<body>
<h2 style="text-align:center;">Servicios Disponibles</h2>
<table>
<tr><th>Nombre</th><th>Descripción</th><th>Duración</th></tr>
<?php foreach ($servicios as $s): ?>
<tr>
<td><?= htmlspecialchars($s['nombre']) ?></td>
<td><?= htmlspecialchars($s['descripcion']) ?></td>
<td><?= htmlspecialchars($s['duracion']) ?> min</td>
</tr>
<?php endforeach; ?>
</table>
<a href="solicitarCita.php" style="display:block;text-align:center;margin-top:20px;">Solicitar Cita</a>
</body>
</html>
