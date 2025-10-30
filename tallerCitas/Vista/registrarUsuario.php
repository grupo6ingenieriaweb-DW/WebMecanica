<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Usuario - Taller Mecánico</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center; /* centra horizontal */
            align-items: center;     /* centra vertical */
            background: linear-gradient(120deg, #4b6cb7, #182848);
            color: #333;
        }

        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: #222;
        }

        input {
            display: block;
            width: 100%;
            margin-bottom: 15px;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        button {
            background-color: #00c6ff;
            color: white;
            border: none;
            padding: 14px 0;
            width: 100%;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0072ff;
        }

        .mensaje {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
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

        p {
            margin-top: 15px;
            font-size: 14px;
        }

        a {
            color: #0072ff;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Registrar Usuario</h2>

    <!-- Mensajes -->
    <?php if (isset($_GET['mensaje'])): ?>
        <?php if ($_GET['mensaje'] == 'exito'): ?>
            <div class="mensaje exito">✅ Registro exitoso.</div>
        <?php elseif ($_GET['mensaje'] == 'error'): ?>
            <div class="mensaje error">❌ Error al registrar el usuario.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="../Controlador/usuarioController.php" method="POST">
        <input type="hidden" name="accion" value="registrar">
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="number" name="telefono" placeholder="Teléfono" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Registrar</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</div>

</body>
</html>
