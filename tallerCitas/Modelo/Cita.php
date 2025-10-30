<?php
require_once "Conexion.php";

class Cita extends Conexion {

    protected $pdo;

    public function __construct() {
        parent::__construct();
        $this->pdo = $this->getConexion();
    }

    /* ==============================
       OBTENER TODAS LAS CITAS (ADMIN)
    =============================== */
    public function obtenerTodas() {
        try {
            $sql = "SELECT c.id, u.nombre AS cliente, s.nombre AS servicio, c.fecha, c.hora, c.estado,
                           v.marca, v.modelo, v.tipo_vehiculo, v.color, v.matricula
                    FROM citas c
                    INNER JOIN usuarios u ON c.id_usuario = u.id
                    INNER JOIN servicios s ON c.id_servicio = s.id
                    INNER JOIN vehiculos v ON c.id_vehiculo = v.id
                    ORDER BY c.fecha DESC, c.hora ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "❌ Error al obtener todas las citas: " . $e->getMessage();
            return [];
        }
    }

    /* ==============================
       REGISTRAR CITA
    =============================== */
    public function registrar($id_usuario, $id_servicio, $id_vehiculo, $fecha, $hora) {
        try {
            $sql = "INSERT INTO citas (id_usuario, id_servicio, id_vehiculo, fecha, hora, estado)
                    VALUES (?, ?, ?, ?, ?, 'pendiente')";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$id_usuario, $id_servicio, $id_vehiculo, $fecha, $hora]);
        } catch (PDOException $e) {
            echo "❌ Error al registrar cita: " . $e->getMessage();
            return false;
        }
    }

    /* ==============================
       VERIFICAR HORARIO OCUPADO
    =============================== */
    public function existeHorarioOcupado($fecha, $hora) {
        try {
            $sql = "SELECT COUNT(*) FROM citas WHERE fecha = ? AND hora = ? AND estado != 'cancelada'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$fecha, $hora]);
            $count = $stmt->fetchColumn();
            return $count > 0;
        } catch (PDOException $e) {
            echo "❌ Error al verificar horario: " . $e->getMessage();
            return true; // prevenir duplicados en caso de error
        }
    }

    /* ==============================
       OBTENER CITAS POR USUARIO
    =============================== */
    public function obtenerPorUsuario($id_usuario) {
        try {
            $sql = "SELECT c.id, s.nombre AS servicio, c.fecha, c.hora, c.estado,
                           v.marca, v.modelo, v.tipo_vehiculo, v.color, v.matricula
                    FROM citas c
                    INNER JOIN servicios s ON c.id_servicio = s.id
                    INNER JOIN vehiculos v ON c.id_vehiculo = v.id
                    WHERE c.id_usuario = ?
                    ORDER BY c.fecha DESC, c.hora ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id_usuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "❌ Error al obtener citas: " . $e->getMessage();
            return [];
        }
    }

    /* ==============================
       CAMBIAR ESTADO DE CITA
    =============================== */
    public function cambiarEstado($id_cita, $nuevoEstado) {
        try {
            if (!in_array($nuevoEstado, ['pendiente', 'realizada', 'cancelada', 'eliminada'])) {
                throw new Exception("Estado no válido");
            }

            $sql = "UPDATE citas SET estado = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nuevoEstado, $id_cita]);
        } catch (Exception $e) {
            echo "❌ Error al cambiar estado: " . $e->getMessage();
            return false;
        }
    }
}
?>
