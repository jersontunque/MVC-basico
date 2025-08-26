<?php
// controllers/productosController.php
require_once __DIR__ . "/../models/productosModelo.php";

class productosControlador {
    private $modelo;

    public function __construct() {
        $this->modelo = new ProductosModelo();
    }

 
    public function insertarProductos() {
        if(isset($_POST['enviar_productos'])){
            if(!empty($_POST['nombre']) && !empty($_POST['precio']) && !empty($_POST['stock'])){
                $nombre = $_POST['nombre'];
                $precio = $_POST['precio'];
                $stock = $_POST['stock'];
                $insercion = $this->modelo->insertarProductos($nombre, $precio, $stock);
                if($insercion){
                    return ['texto' => "se inserto correctamente", 'tipo' => "correcto"];
                }else{
                    return ['texto' => "hubo un error" , 'tipo' => "error"];
                }
            }
            else{
                return ['texto' => "completa los cuadros", 'tipo' => "error"];
            }
        }
        return false;
    }

    public function listar(){
        return $this->modelo->listarProductos();
    }



    public function Eliminar(){
        if(isset($_POST['eliminarID'])){
            $eliminar = $_POST['id_producto'];
            $mensaje  = $this->modelo->eliminarId($eliminar);

        }
    }

    public function BuscarPorId(){
        $id=$_GET['id'];
        $buscador = $this->modelo->buscarPorIdTabla($id);
        if($buscador){
            return $buscador;
        }
    }


    public function actualizar(){ 
    if(isset($_POST['editar_id'])){
        $id = $_GET['id'];
    $nombre = $_POST['nombre_cambiar'];
    $precio = $_POST['precio_cambiar'];
    $stock = $_POST['stock_cambiar'];
        $envioDato = $this->modelo->ActualizarProductos($id,$nombre,$precio,$stock);
        return $envioDato;
    }

}


}