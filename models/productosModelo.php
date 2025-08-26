<?php
// models/productosModelo.php
include_once(__DIR__ . "/../config/conexion.php");

class ProductosModelo {
    private $conexion;

    public function __construct(){
        $this->conexion = new Conexion;
    }

    public function insertarProductos($nombreProd, $precio, $stock){
        $cn = $this->conexion->conectar();
        $sql = "INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)";
        $stmt = $cn->prepare($sql);
        $stmt->bindParam(1, $nombreProd, PDO::PARAM_STR);
        $stmt->bindParam(2, $precio,PDO::PARAM_INT);
        $stmt->bindParam(3, $stock,PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listarProductos(){
        $cn = $this->conexion->conectar();
        $sql = "SELECT id_producto, nombre, precio, stock FROM productos";
        $stmt = $cn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminarId($id){
        $cn = $this->conexion->conectar();
        $sql = "DELETE FROM `productos` WHERE id_producto = ?";
        $stmt = $cn->prepare($sql);
        $stmt->bindParam(1,$id,PDO::PARAM_INT);
        return $stmt->execute();
    }


    public function buscarPorIdTabla($id){
        $cn =  $this->conexion->conectar();
        $sql = "SELECT * FROM `productos` where id_producto = ?";
        $stmt = $cn->prepare($sql);
        $stmt->bindParam(1,$id,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->Fetch(PDO::FETCH_ASSOC);
    }

    public function ActualizarProductos($id,$nombre,$precio,$stock){
        $cn = $this->conexion->conectar();
        $sql = "UPDATE productos SET nombre= ?, precio = ? , stock = ?  WHERE id_producto = ?";
        $stmt = $cn->prepare($sql);
        $stmt->bindParam(1,$nombre,PDO::PARAM_STR);
        $stmt->bindParam(2,$precio,PDO::PARAM_INT);
        $stmt->bindParam(3,$stock, PDO::PARAM_INT);
        $stmt->bindParam(4,$id,PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>