<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link
                href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
                rel="stylesheet"
                integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
                crossorigin="anonymous"
            />
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
            
</head>
<body>
    <?php 
    $nombre = $_GET['id'];
    ?>
    <div class="w-50 mx-auto">
        <h1>Tus Datos</h1>
        <p>Nombre: <?php echo $idtabla['nombre']?></p>
        <p>Precio: <?php echo $idtabla['precio'] ?></p>
        <p>Stock: <?php echo $idtabla['stock'] ?></p>
        <form action="" method="POST">
            <label class="form-label">Nombre</label>
            <input class="form-control" type="text" name="nombre_cambiar" placeholder="...">
            <label class="form-label">Precio</label>
            <input class="form-control" type="text" name="precio_cambiar" placeholder="...">
            <label class="form-label">Stock</label>
            <input class="form-control" type="text" name="stock_cambiar" placeholder="..." >
            <br>
            <button type="submit "class="btn btn-warning" name="editar_id">Confirmar cambio</button>
            <button class="btn btn-light"><a href="./tablas.php">Cancelar</a></button>
        </form>
    </div>

</body>
</html>