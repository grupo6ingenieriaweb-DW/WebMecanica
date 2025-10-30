<?php
require_once "Conexion.php";

class Contacto {
    private $pdo;

    public function __construct() {
        $db = new Conexion();
        $this->pdo = $db->getConexion();
    }

    /* ================================
       📨 Enviar mensaje (Cliente)
    ================================= */
    public function enviarMensaje($id_usuario, $nombre, $correo, $asunto, $mensaje) {
        try {
            $sql = "INSERT INTO contacto (id_usuario, nombre, correo, asunto, mensaje, estado, fecha)
                    VALUES (?, ?, ?, ?, ?, 'pendiente', NOW())";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id_usuario, $nombre, $correo, $asunto, $mensaje]);
        } catch (PDOException $e) {
            error_log("Error al enviar mensaje: " . $e->getMessage());
            return false;
        }
    }

    /* ================================
       📋 Listar todos los mensajes (Admin)
    ================================= */
    public function listarMensajes() {
        try {
            $sql = "SELECT c.id, c.id_usuario, c.nombre, c.correo, c.asunto, 
                           c.mensaje, c.fecha, c.estado, 
                           u.nombre AS cliente_nombre
                    FROM contacto c
                    INNER JOIN usuarios u ON c.id_usuario = u.id
                    ORDER BY c.fecha DESC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al listar mensajes: " . $e->getMessage());
            return [];
        }
    }

    /* ================================
       🔄 Cambiar estado de mensaje
    ================================= */
    public function cambiarEstado($id, $nuevoEstado) {
        try {
            if (!in_array($nuevoEstado, ['pendiente', 'resuelto'])) {
                throw new Exception("Estado no válido");
            }

            $sql = "UPDATE contacto SET estado = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nuevoEstado, $id]);
        } catch (Exception $e) {
            error_log("Error al cambiar estado: " . $e->getMessage());
            return false;
        }
    }
}
?>
