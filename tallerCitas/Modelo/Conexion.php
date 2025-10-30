<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

class Conexion {
    private $host = "b20pp7o5pnawv14dshb6-mysql.services.clever-cloud.com";
    private $dbname = "b20pp7o5pnawv14dshb6";
    private $user = "uz5b7sni4ffmvffp";
    private $password = "uQ0qwRQ0JaDlWe5g3NK9";
    private $port = 3306;
    protected $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host=$this->host;dbname=$this->dbname;port=$this->port;charset=utf8",
                $this->user,
                $this->password
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }

    public function getConexion() {
        return $this->pdo;
    }
}
?>
