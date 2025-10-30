<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once "../Modelo/Cita.php";
require_once "../Modelo/Conexion.php";

$cita = new Cita();
$citas = $cita->obtenerPorUsuario($_SESSION['usuario']['id']);

$conexion = new Conexion();
$pdo = $conexion->getConexion();
$servicios = $pdo->query("SELECT * FROM servicios")->fetchAll(PDO::FETCH_ASSOC);

$mensaje = "";
if (isset($_GET['mensaje'])) {
    switch ($_GET['mensaje']) {
        case "exito": $mensaje = "✅ Cita registrada correctamente."; break;
        case "ocupado": $mensaje = "⚠️ Horario no disponible, elige otra hora."; break;
        case "cancelada": $mensaje = "🟡 Cita cancelada correctamente."; break;
        case "error": $mensaje = "❌ Error al procesar la acción."; break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitar Cita</title>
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
            text-align: center;
            margin-bottom: 20px;
        }
        .menu a {
            margin: 0 10px;
            text-decoration: none;
            color: #00c6ff;
            font-weight: bold;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .formulario {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(255,255,255,0.2);
        }
        .formulario h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .campos {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .columna {
            flex: 1;
            min-width: 250px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            background-color: #00c6ff;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
        }
        button:hover {
            background-color: #0072ff;
        }
        .mensaje {
            font-weight: bold;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="menu">
        <a href="menuCliente.php">🏠 Menú Principal</a>
        <a href="historialCitas.php">📝 Historial de Citas</a>
        <a href="contacto.php">✉️ Contacto / Soporte</a>
        <a href="logout.php" style="color:red;">🚪 Cerrar Sesión</a>
    </div>

    <div class="container">
        <div class="formulario">
            <h2>Solicitar Cita</h2>
            <?php if ($mensaje): ?>
                <p class="mensaje"><?= $mensaje ?></p>
            <?php endif; ?>
            <form action="../Controlador/citaController.php" method="POST">
                <input type="hidden" name="accion" value="registrar_cita">
                <div class="campos">
                    <div class="columna">
                        <label>Servicio:</label>
                        <select name="id_servicio" required>
                            <option value="">Seleccione un servicio</option>
                            <?php foreach ($servicios as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= $s['nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label>Fecha:</label>
                        <input type="date" name="fecha" required>
                        <label>Hora:</label>
                        <select name="hora" id="hora" required></select>
                    </div>

                    <div class="columna">
                        <label>Marca:</label>
                        <input type="text" name="marca" required>
                        <label>Modelo:</label>
                        <input type="text" name="modelo" required>
                        <label>Tipo de Vehículo:</label>
                        <input type="text" name="tipo_vehiculo" required>
                        <label>Color:</label>
                        <input type="text" name="color" required>
                        <label>Matrícula:</label>
                        <input type="text" name="matricula" required>
                    </div>
                </div>
                <button type="submit">Registrar Cita</button>
            </form>
        </div>
    </div>

    <script>
        const horaSelect = document.getElementById('hora');
        for(let h=9; h<=19; h++){
            for(let m=0; m<60; m+=10){
                if(h===19 && m>0) continue;
                let horaStr = String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0');
                let option = document.createElement('option');
                option.value = horaStr;
                option.textContent = horaStr;
                horaSelect.appendChild(option);
            }
        }
    </script>
</body>
</html>
