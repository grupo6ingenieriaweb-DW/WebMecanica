<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";
if (isset($_GET['mensaje'])) {
    switch ($_GET['mensaje']) {
        case "exito":
            $mensaje = "✅ Mensaje enviado correctamente.";
            break;
        case "error":
            $mensaje = "❌ Error al enviar el mensaje, inténtalo nuevamente.";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contacto / Soporte</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #4b6cb7, #182848);
    color: #fff;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
}

/* Menú horizontal */
.menu {
    text-align: center;
    margin-bottom: 20px;
}
.menu a {
    display: inline-block;
    margin: 0 15px;
    text-decoration: none;
    color: #00c6ff;
    font-weight: bold;
    transition: 0.3s;
}
.menu a:hover {
    color: #0072ff;
}

.container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
}
.formulario {
    background: rgba(255,255,255,0.1);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(255,255,255,0.2);
    width: 400px;
}
.formulario h2 {
    text-align: center;
    margin-bottom: 20px;
}
input, textarea, button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 6px;
    border: none;
}
button {
    background-color: #00c6ff;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background-color: #0072ff;
}
a.volver {
    color: #fff;
    text-decoration: underline;
    display: block;
    margin-top: 15px;
    text-align: center;
}
.mensaje {
    font-weight: bold;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    text-align: center;
}
.exito { background-color: #d4edda; color: #155724; }
.error { background-color: #f8d7da; color: #721c24; }

@media(max-width: 900px){
    .container { flex-direction: column; align-items: center; }
    .formulario { width: 100%; }
}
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
    <div class="formulario">
        <h2>Contacto / Soporte</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje <?= $_GET['mensaje']=='exito'?'exito':'error' ?>"><?= $mensaje ?></div>
        <?php endif; ?>
        <form action="../Controlador/contactoController.php" method="POST">
            <input type="hidden" name="accion" value="enviar_mensaje">
            <input type="text" name="nombre" placeholder="Tu nombre" required value="<?= $_SESSION['usuario']['nombre'] ?>">
            <input type="email" name="correo" placeholder="Tu correo" required>
            <input type="text" name="asunto" placeholder="Asunto" required>
            <textarea name="mensaje" placeholder="Escribe tu mensaje" rows="5" required></textarea>
            <button type="submit">Enviar Mensaje</button>
        </form>
        <a href="solicitarCita.php" class="volver">⬅ Volver a mis citas</a>
    </div>
</div>

</body>
</html>
