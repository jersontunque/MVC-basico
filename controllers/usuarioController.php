<?php 
require_once(__DIR__ . "/../models/usuarioModelo.php");

class usuarioController{
    private $modelo;
    public function __construct(){
        $this->modelo = new UsuarioModelo();
    }

    public function insertarDatos(){
        if(isset($_POST['enviar'])){
            if(!empty($_POST['nombre']) && !empty($_POST['edad'])){
                $nombre = $_POST['nombre'];
                $edad = $_POST['edad'];
                $envio = $this->modelo->insertar($nombre,$edad);
                if($envio){
                    return ['texto' => "Se ingreso correctamente los datos", 'tipo' => "correcto"];
                } else{
                    return ['texto' => "hubo un error en el ingreso de datos", 'tipo' => "error"];
                }
            }
            else{
            return ['texto' => "completa los campos solicitados", 'tipo' => "error"];
        }
        }
        return null;
    }


    public function mostrar(){
        return $this->modelo->seleccionar();
    }


    public function eliminar(){
        if(isset($_POST['Eliminar'])){
            $id = $_POST['idusuario'];
            $idEliminar = $this->modelo->eliminarPorID($id);
        }
    }

    public function BuscarPorId(){
        $id = $_GET['id'];
        $buscador = $this->modelo->buscarPorIdTabla($id);
        if($buscador){
            return $buscador;
        }
    }

    public function Actualizar(){
        if(isset($_POST['editar_id'])){
            if(!empty($_POST['usuario_cambiar']) && !empty($_POST['edad_cambiar'])){
                $id=$_GET['id'];
                $nombre = $_POST['usuario_cambiar'];
                $edad = $_POST['edad_cambiar'];
                return $this->modelo->ActualizarUsuario($id,$nombre,$edad);
            }
        }
    }



}


?>