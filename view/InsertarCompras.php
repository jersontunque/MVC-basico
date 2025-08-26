<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="assets/usuario.css">

</head>

<body>

    <div class="container mt-5 w-25 border border-primary p-4">
        <form method="POST" action="">
            <h2>Productos</h2>
            <label>Nombre</label>
            <input type="text" id="nombre" class="form-control" name="nombre" required>
            <label class="mt-3">Precio</label>
            <input type="number" id="precio" class="form-control" name="precio">
            <label class="mt-3">Stock</label>
            <input type="number" id="stock" class="form-control" name="stock">
            <button type="submit" class="btn btn-primary mt-3" name="enviar_productos">Enviar</button>
        </form>

        <?php  if(!empty($mensaje)):?>
        <div class="mt-5  <?php echo $mensaje['tipo']?>">
            <?php echo $mensaje['texto']?>
        </div>
        <?php endif;?>
    </div>


</body>

</html>