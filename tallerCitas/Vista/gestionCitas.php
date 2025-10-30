<?php
session_start();

// 🔹 Verificar sesión de administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin') {
    header("Location: ../Vista/login.php");
    exit;
}

require_once "../Modelo/Cita.php";
$cita = new Cita();
$listaCitas = $cita->obtenerTodas(); // Incluye datos de vehículo
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Citas</title>
<style>
body { font-family: Arial,sans-serif; background: linear-gradient(120deg,#4b6cb7,#182848); margin:0; padding:0; display:flex; justify-content:center; align-items:center; height:100vh; color:#333; }
.container { width:95%; max-width:1200px; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.3); overflow-y:auto; max-height:90vh; }
h2 { text-align:center; margin-bottom:25px; color:#222; }
table { width:100%; border-collapse:collapse; margin-top:15px; font-size:14px; }
th, td { padding:10px 8px; border-bottom:1px solid #ddd; text-align:center; }
th { background-color:#0072ff; color:#fff; }
tr:hover { background-color:#f2f2f2; }
.btn { padding:6px 12px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; margin:2px 0; transition:.3s; }
.btn-approve { background-color:#38a169; color:#fff; }
.btn-approve:hover { background-color:#2f855a; }
.btn-cancel { background-color:#dd6b20; color:#fff; }
.btn-cancel:hover { background-color:#c05621; }
.btn-delete { background-color:#c53030; color:#fff; }
.btn-delete:hover { background-color:#9b2c2c; }
.btn-back { display:inline-flex; align-items:center; justify-content:center; gap:8px; background-color:#00c6ff; color:#fff; text-decoration:none; padding:12px 20px; border-radius:8px; margin-top:25px; transition:.3s; }
.btn-back:hover { background-color:#0072ff; }
.top-section { display:flex; justify-content:space-between; align-items:center; }
.admin-name { font-size:16px; color:#333; }
.mensaje { text-align:center; font-weight:bold; margin-bottom:15px; }
.mensaje.exito { color:green; }
.mensaje.error { color:red; }
.estado-pendiente { color:#ed8936; font-weight:bold; }
.estado-realizada { color:#38a169; font-weight:bold; }
.estado-cancelada { color:#c53030; font-weight:bold; }
</style>
</head>
<body>
<div class="container">
    <div class="top-section">
        <h2>📅 Gestión de Citas</h2>
        <div class="admin-name">👤 <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></div>
    </div>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="mensaje <?= $_GET['mensaje']=='actualizado'?'exito':'error' ?>">
            <?= $_GET['mensaje']=='actualizado'?'✅ Estado actualizado correctamente':'❌ Ocurrió un error al actualizar' ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Cliente</th><th>Servicio</th><th>Fecha</th><th>Hora</th><th>Estado</th><th>Vehículo</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($listaCitas)): ?>
            <?php foreach($listaCitas as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['id']) ?></td>
                <td><?= htmlspecialchars($c['cliente']) ?></td>
                <td><?= htmlspecialchars($c['servicio']) ?></td>
                <td><?= htmlspecialchars($c['fecha']) ?></td>
                <td><?= htmlspecialchars($c['hora']) ?></td>
                <td class="estado-<?= strtolower($c['estado']) ?>"><?= htmlspecialchars(ucfirst($c['estado'])) ?></td>
                <td>
                    <?= htmlspecialchars($c['marca'] ?? '-') ?> <?= htmlspecialchars($c['modelo'] ?? '-') ?> (<?= htmlspecialchars($c['tipo_vehiculo'] ?? '-') ?>)<br>
                    Color: <?= htmlspecialchars($c['color'] ?? '-') ?><br>
                    Matrícula: <?= htmlspecialchars($c['matricula'] ?? '-') ?>
                </td>
                <td>
                    <?php if($c['estado'] != 'eliminada'): ?>
                        <form action="../Controlador/citaController.php" method="POST" style="display:inline;">
                            <input type="hidden" name="accion" value="actualizar_estado">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <select name="estado" required>
                                <option value="pendiente" <?= $c['estado']=='pendiente'?'selected':'' ?>>Pendiente</option>
                                <option value="realizada" <?= $c['estado']=='realizada'?'selected':'' ?>>Realizada</option>
                                <option value="cancelada" <?= $c['estado']=='cancelada'?'selected':'' ?>>Cancelada</option>
                            </select>
                            <button type="submit" class="btn btn-approve">Actualizar</button>
                        </form>

                        <form action="../Controlador/citaController.php" method="POST" style="display:inline;">
                            <input type="hidden" name="accion" value="actualizar_estado">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="estado" value="eliminada">
                            <button type="submit" class="btn btn-delete">🗑 Eliminar</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8">No hay citas registradas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div style="text-align:center;">
        <a href="menuAdmin.php" class="btn-back">🏠 Volver al Menú Principal</a>
    </div>
</div>
</body>
</html>
