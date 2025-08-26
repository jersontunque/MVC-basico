    <?php 
    include_once("controllers/usuarioController.php");

    // Instanciar el controlador
    $controller = new usuarioController();

    // Ejecutar la lógica si se envió el formulario
    $mensaje = $controller->insertarDatos();

    include_once("view/includes/header.php");
    include_once("view/datosUsuarios.php");
    ?>
