<?php 
include_once("view/includes/header.php");
include_once("controllers/productosController.php");


$controlador_compras = new productosControlador();

$mensaje = $controlador_compras->insertarProductos();
include_once("view/insertarCompras.php");

?>
