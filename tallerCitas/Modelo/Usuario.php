<?php
require_once "Conexion.php";

class Usuario extends Conexion {

    protected $pdo;

    public function __construct() {
        parent::__construct();
        $this->pdo = $this->getConexion();
    }

    /* =============================
       REGISTRAR USUARIO
    ============================= */
    public function registrar($nombre, $correo, $telefono, $passwordHash, $rol = 'cliente') {
        try {
            $sql = "INSERT INTO usuarios (nombre, correo, telefono, password, rol, estado)
                    VALUES (?, ?, ?, ?, ?, 'habilitado')";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nombre, $correo, $telefono, $passwordHash, $rol]);
        } catch (PDOException $e) {
            echo "❌ Error al registrar usuario: " . $e->getMessage();
            return false;
        }
    }

    /* =============================
       LOGIN USUARIO
    ============================= */
    public function login($correo) {
        try {
            $sql = "SELECT * FROM usuarios WHERE correo = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$correo]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "❌ Error en login(): " . $e->getMessage();
            return false;
        }
    }

    /* =============================
       OBTENER TODOS LOS USUARIOS
    ============================= */
    public function obtenerUsuarios() {
        try {
            $sql = "SELECT id, nombre, correo, telefono, rol, estado FROM usuarios";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "❌ Error al obtener usuarios: " . $e->getMessage();
            return [];
        }
    }

    /* =============================
       CAMBIAR ESTADO DE USUARIO
    ============================= */
    public function cambiarEstado($id, $nuevoEstado) {
        try {
            // Validar valores permitidos
            if (!in_array($nuevoEstado, ['habilitado', 'inhabilitado'])) {
                throw new Exception("Estado no válido");
            }

            $sql = "UPDATE usuarios SET estado = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nuevoEstado, $id]);
        } catch (Exception $e) {
            echo "❌ Error al cambiar estado: " . $e->getMessage();
            return false;
        }
    }
}
?>
