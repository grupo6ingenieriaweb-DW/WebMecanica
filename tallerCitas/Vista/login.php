<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Taller Mecánico</title>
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

        form {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px; /* mantenemos el mismo ancho del cuadro */
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            text-align: center;
        }

        h1 {
            color: #222;
            margin-bottom: 25px;
            font-size: 28px;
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

    <form action="../Controlador/usuarioController.php" method="POST">
        <h1>Iniciar Sesión</h1>

        <!-- 🔔 Mostrar mensajes -->
        <?php if (isset($_GET['mensaje'])): ?>
            <?php if ($_GET['mensaje'] == 'logout'): ?>
                <div class="mensaje exito">✅ Sesión cerrada correctamente.</div>
            <?php elseif ($_GET['mensaje'] == 'errorLogin'): ?>
                <div class="mensaje error">❌ Credenciales incorrectas. Verifica tu correo y contraseña.</div>
            <?php elseif ($_GET['mensaje'] == 'errorCampos'): ?>
                <div class="mensaje error">⚠️ Por favor, completa todos los campos.</div>
            <?php endif; ?>
        <?php endif; ?>

        <input type="hidden" name="accion" value="login">
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
        <p>¿No tienes cuenta? <a href="registrarUsuario.php">Regístrate</a></p>
    </form>
</body>
</html>
