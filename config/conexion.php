<?php 
class Conexion {
    private $bd_name = "db_practica";
    private $host = "localhost";
    private $usuario = "root";
    private $contraseña = "";

    public function conectar() {
        try {
            $conexion = new PDO("mysql:host=$this->host;dbname=$this->bd_name;charset=utf8", $this->usuario, $this->contraseña);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>
