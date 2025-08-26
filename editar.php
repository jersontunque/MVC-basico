<?php 
$id= $_GET['id'] ?? null;
$tipo = $_GET['tipo'] ?? null;

if(!$tipo || !$id){
    die("Faltan parametros");
}


if($tipo == "usuario"){
    include_once("./controllers/usuarioController.php");
$controladorUsuario = new usuarioController();
$controladorUsuario->Actualizar();
$idtabla = $controladorUsuario->BuscarPorId();
$vista = include_once("./view/editarDatoUsuario.php");

}


if($tipo == "producto"){
    include_once("./controllers/productosController.php");
$controladorProducto = new productosControlador();
$controladorProducto->actualizar();
$idtabla = $controladorProducto->buscarPorId();
$vista = include_once("./view/editarDatoproducto.php");

}







?>
