<?php 

    include_once("controllers/usuarioController.php");
    include_once("controllers/productosController.php");

    $controllerUsuario = new usuarioController();
    $usuarios = $controllerUsuario->mostrar();
    $controllerUsuario->eliminar();
// ---------------------------------- 

    $controllerProductos = new productosControlador();
    $controllerProductos->Eliminar();
    $productos = $controllerProductos->listar();
    include_once("view/includes/header.php");
    include_once("./view/tablasDatos.php");
?>