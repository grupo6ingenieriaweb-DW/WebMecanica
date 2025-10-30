<?php
// Modelo/Vehiculo.php
require_once "Conexion.php";

class Vehiculo extends Conexion {

    protected $pdo;

    public function __construct() {
        parent::__construct();
        // Usamos el método público/protegido que devuelve el PDO desde Conexion
        $this->pdo = $this->getConexion();
    }

    /**
     * Registrar vehículo solo si no existe por matrícula.
     * Devuelve id del vehículo (int) o false en caso de error.
     */
    public function registrarSiNoExiste($id_usuario, $marca, $modelo, $tipo_vehiculo, $color, $matricula) {
        try {
            // Normalizar matrícula (opcional)
            $matricula = trim(strtoupper($matricula));

            // Buscar si ya existe la matrícula
            $sql = "SELECT id FROM vehiculos WHERE matricula = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$matricula]);
            $vehiculo = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($vehiculo && isset($vehiculo['id'])) {
                return (int)$vehiculo['id']; // ya existe, devolver id
            }

            // Insertar nuevo vehículo
            $sql = "INSERT INTO vehiculos (id_usuario, marca, modelo, tipo_vehiculo, color, matricula)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $ok = $stmt->execute([
                $id_usuario,
                $marca,
                $modelo,
                $tipo_vehiculo,
                $color,
                $matricula
            ]);

            if ($ok) {
                return (int)$this->pdo->lastInsertId();
            } else {
                return false;
            }
        } catch (PDOException $e) {
            // Mostrar error (en desarrollo). En producción registrar en log.
            echo "❌ Error al registrar vehículo: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Obtener vehículos por usuario (opcional, útil para listar)
     */
    public function obtenerPorUsuario($id_usuario) {
        try {
            $sql = "SELECT id, marca, modelo, tipo_vehiculo, color, matricula
                    FROM vehiculos
                    WHERE id_usuario = ?
                    ORDER BY id DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id_usuario]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "❌ Error al obtener vehículos: " . $e->getMessage();
            return [];
        }
    }
}
?>
