<?php
require_once "Conexion.php";

class Servicio {
    private $pdo;

    public function __construct() {
        $db = new Conexion();
        $this->pdo = $db->getConexion();
    }

    // Listar todos los servicios
    public function listar() {
        try {
            $sql = "SELECT id, nombre, descripcion, duracion FROM servicios";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "❌ Error al listar servicios: " . $e->getMessage();
            return [];
        }
    }

    // Agregar un nuevo servicio (para admin)
    public function agregar($nombre, $descripcion, $duracion) {
        try {
            $sql = "INSERT INTO servicios (nombre, descripcion, duracion) VALUES (?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nombre, $descripcion, $duracion]);
        } catch (PDOException $e) {
            echo "❌ Error al agregar servicio: " . $e->getMessage();
            return false;
        }
    }
}
?>
