<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <h3 class="mt-5">Tabla usuarios</h3>
    <div class="mt-5 w-50 mx-auto">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($usuarios)): ?>
                    <tr>
                        <td class="text-center" colspan="3">No hay ningun dato, porfavor ingrese los usuarios
                            <br>
                            <a class="btn btn-success"href="./index.php">Ingresar Usuarios</a>
                        </td>
                    </tr>
                    <?php endif;?>

                <?php foreach($usuarios as $filas): ?>
                <tr>
                    <td><?php echo $filas['id_usuario']?></td>
                    <td><?php echo $filas['nombre']?></td>
                    <td><?php echo $filas['edad']?></td>
                    <td class="d-flex">
                        <form method="POST" class="me-2">
                            <input type="hidden" name="idusuario" value="<?php echo $filas['id_usuario']?>">
                            <button class="btn btn-danger" name="Eliminar">Eliminar</button>
                        </form>
                        <a href="editar.php?tipo=usuario&id=<?php echo $filas['id_usuario']?>"
                            class="btn btn-warning">Editar</a>


                    </td>
                </tr>
                <?php endforeach;?>
            </tbody>
        </table>
    </div>

    <div>
        <h3>Tablas Productos</h3>
        <div class="table-responsive w-50 mx-auto">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID Producto</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($productos)):?>

                    <tr>
                        <td class="text-center"colspan="4">No hay productos, Porfavor ingresa unos datos
                            <br>
                            <a class="btn btn-success"href="./compras.php">Ingresar productos</a>
                        </td>
                    </tr>
                    <?php else: ?>

                    <?php foreach($productos as $fila): ?>
                    <tr>
                        <td><?php echo $fila['id_producto']; ?></td>
                        <td><?php echo $fila['nombre']; ?></td>
                        <td><?php echo $fila['precio']; ?></td>
                        <td><?php echo $fila['stock']; ?></td>
                        <td class="d-flex">
                            <form method="POST" class="me-2">
                                <input type="hidden" name="id_producto" value="<?php echo $fila['id_producto']; ?>">
                                <button class="btn btn-danger" name="eliminarID">Eliminar</button>
                            </form>
                            <a href="editar.php?tipo=producto&id=<?php echo $fila['id_producto']?>"
                                class="btn btn-warning">Editar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>