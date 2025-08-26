<!DOCTYPE html>
<html lang="en">

<head>
    <title>Usuarios</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="assets/usuario.css">

</head>

<body>
    <div class="mt-5 border border-primary p-2 mx-auto w-50">
        <form method="POST">
            <label class="label-form"> nombre</label>

            <input class="form-control" type="text" name="nombre">
            <br>
            <labe class="form-label"> Edad</labe>

            <input class="form-control" type="text" name="edad">
            <br>
            <button type="submit" name="enviar" class="btn btn-info">Enviar</button>
        </form>
    </div>
    <?php 
    if(!empty($mensaje)) :?>
    <div class="<?php echo $mensaje['tipo']?>">
        <?php echo $mensaje['texto'] ?>
    </div>

    <?php endif;?>

</body>

</html>