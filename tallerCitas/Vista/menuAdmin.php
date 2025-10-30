<?php
session_start();

// 🔹 Verificar que haya sesión iniciada y sea admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin') {
    header("Location: ../Vista/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Administrador</title>
    <style>
        /* 🔹 General */
        * {
            box-sizing: border-box; /* Para que padding no aumente el ancho */
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #4b6cb7, #182848);
            color: #333;
            margin: 0;
            padding: 0;

            /* ✅ Centrado completo del contenedor */
            display: flex;
            justify-content: center; /* centro horizontal */
            align-items: center;     /* centro vertical */
            height: 100vh;           /* altura total de la ventana */
        }

        .container {
            max-width: 400px;
            width: 90%; /* ancho adaptable */
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            text-align: center;
        }

        h2 {
            color: #222;
            margin-bottom: 30px;
        }

        /* 🔹 BOTONES PRINCIPALES VERTICALES */
        .menu-buttons {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center; /* centra los botones dentro del contenedor */
        }

        .menu-buttons a {
            background-color: #00c6ff;
            color: white;
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 8px;
            font-size: 18px;
            transition: 0.3s;
            width: 100%; /* ocupa todo el ancho disponible del contenedor */
            max-width: 300px; /* para que no se salga visualmente */
            text-align: left;
            display: flex;
            align-items: center;
            gap: 10px; /* espacio entre emoji y texto */
        }

        .menu-buttons a:hover {
            background-color: #0072ff;
        }

        /* 🔹 BOTÓN DE CIERRE */
        .logout-btn {
            background-color: #c53030;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 30px;
            transition: 0.3s;
            width: 100%;
            max-width: 300px; /* coincide con ancho de botones */
        }

        .logout-btn:hover {
            background-color: #9b2c2c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?> 👋</h2>
        <div class="menu-buttons">
            <a href="gestionUsuarios.php">👤 Gestión de Usuarios</a>
            <a href="gestionCitas.php">📅 Gestión de Citas</a>
            <a href="gestionMensajes.php">💬 Mensajes Enviados</a>
        </div>
        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">🚪 Cerrar Sesión</button>
        </form>
    </div>
</body>
</html>
