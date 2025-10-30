<?php
session_start();

// 🔹 Verificar si el usuario está logueado y es cliente
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'cliente') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Cliente - Taller Mecánico</title>
    <style>
        /* 🔹 General */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #4b6cb7, #182848);
            color: #fff;
            margin: 0;

            /* ✅ Centrado completo del contenedor */
            display: flex;
            justify-content: center; /* horizontal */
            align-items: center;     /* vertical */
            height: 100vh;           /* altura total de la ventana */
        }

        .menu-container {
            background: #fff; /* fondo blanco */
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            max-width: 400px;
            width: 90%;
            color: #333; /* texto oscuro dentro del cuadro */
        }

        h1 {
            margin-bottom: 30px;
            color: #222;
        }

        /* 🔹 BOTONES VERTICALES */
        .menu-buttons {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center; /* centra los botones */
        }

        .menu-buttons a, .menu-buttons button {
            color: white;
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 8px;
            font-size: 18px;
            transition: 0.3s;
            width: 100%;
            max-width: 300px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px; /* espacio entre emoji y texto */
            border: none;
            cursor: pointer;
        }

        /* 🔹 BOTONES PRINCIPALES */
        .menu-buttons a {
            background-color: #00c6ff;
        }

        .menu-buttons a:hover {
            background-color: #0072ff;
        }

        /* 🔹 BOTÓN DE CIERRE CON MISMO ESTILO */
        .logout-btn {
            background-color: #c53030;
        }

        .logout-btn:hover {
            background-color: #9b2c2c;
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?> 👋</h1>

        <div class="menu-buttons">
            <a href="solicitarCita.php">📅 Solicitar Citas</a>
            <a href="historialCitas.php">📝 Historial de Citas</a>
            <a href="contacto.php">💬 Contacto de Soporte</a>

            <form action="logout.php" method="POST">
                <button type="submit" class="logout-btn">🚪 Cerrar Sesión</button>
            </form>
        </div>
    </div>
</body>
</html>
