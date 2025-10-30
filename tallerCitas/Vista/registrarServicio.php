<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Servicio</title>
<style>
body { font-family: Arial, sans-serif; background-color: #eef2f3; display: flex; justify-content: center; align-items: center; height: 100vh; }
.form-container { background-color: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
input, textarea, button { width: 100%; padding: 10px; margin-top: 8px; border-radius: 5px; border: 1px solid #ccc; }
button { background-color: #2b6cb0; color: white; border: none; cursor: pointer; }
button:hover { background-color: #2c5282; }
.mensaje { margin-bottom: 15px; padding: 10px; border-radius: 5px; text-align: center; font-weight: bold; }
.exito { background-color: #d4edda; color: #155724; }
.error { background-color: #f8d7da; color: #721c24; }
</style>
</head>
<body>

<div class="form-container">
<h2>Registrar Servicio</h2>

<?php if (isset($_GET['mensaje'])): ?>
    <?php if ($_GET['mensaje'] == 'exito'): ?>
        <div class="mensaje exito">✅ Servicio agregado correctamente.</div>
    <?php elseif ($_GET['mensaje'] == 'error'): ?>
        <div class="mensaje error">❌ Error al agregar servicio.</div>
    <?php endif; ?>
<?php endif; ?>

<form action="../Controlador/servicioController.php" method="POST">
    <input type="hidden" name="accion" value="agregar_servicio">
    <label>Nombre del servicio:</label>
    <input type="text" name="nombre" required>
    <label>Descripción:</label>
    <textarea name="descripcion" rows="4" required></textarea>
    <label>Duración (minutos):</label>
    <input type="number" name="duracion" required>
    <button type="submit">Agregar Servicio</button>
</form>
<a href="vistaAdmin.php">Volver al panel</a>
</div>

</body>
</html>
