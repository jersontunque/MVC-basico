<?php 
require_once(__DIR__ . "/../config/conexion.php");


class UsuarioModelo{
    private $conexion;
    public function __construct(){
        $this->conexion = new Conexion();
    }

    public function insertar($nombre, $edad){
        $cn = $this->conexion->conectar();
        $sql = "INSERT INTO usuarios (nombre, edad) VALUES (?,?)";
        $sql = $cn->prepare($sql);
        $sql->bindParam(1,$nombre, PDO::PARAM_STR);
        $sql->bindParam(2,$edad,PDO::PARAM_INT);
        return $sql->execute();
    }

    public function seleccionar(){
        $cn = $this->conexion->conectar();
        $sql = "SELECT id_usuario, nombre, edad FROM usuarios";
        $sql = $cn->prepare($sql);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);

    }

    public function eliminarPorID($id){
        $cn = $this->conexion->conectar();
        $sql = "DELETE from usuarios WHERE id_usuario = ?";
        $sql = $cn->prepare($sql);
        $sql->bindParam(1, $id, PDO::PARAM_INT);
        return $sql->execute();

        
    }
      public function buscarPorIdTabla($id){
        $cn =  $this->conexion->conectar();
        $sql = "SELECT * FROM usuarios where id_usuario = ?";
        $stmt = $cn->prepare($sql);
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->Fetch(PDO::FETCH_ASSOC);
    }

    public function ActualizarUsuario($id,$nombre,$edad){
        $cn = $this->conexion->conectar();
        $sql = "UPDATE `usuarios` SET nombre=?, edad = ? WHERE id_usuario = ?";
        $stmt = $cn->prepare($sql);
        $stmt->bindParam(1,$nombre, PDO::PARAM_STR);
        $stmt->bindParam(2,$edad, PDO::PARAM_INT);
        $stmt->bindParam(3,$id,PDO::PARAM_INT);
        $stmt->execute();
        return  $stmt->execute();
    }


}

?>