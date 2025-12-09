<?php

include "../Datos/Conexion.php";
include "../Datos/Usuarios.php";

$u = new Usuarios();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="formulario.php">Nuevo</a>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th></th>
            <th></th>
        </tr>
        <?php foreach ($u->listar() as $usuario) {?>
            <tr>
                <td><?php echo $usuario->id?></td>
                <td><?php echo $usuario->nombre?></td>
                <td><?php echo $usuario->email?></td>
                <td><?php echo $usuario->rol?></td>
                <td><a href="formulario.php?<?php echo http_build_query([
                    'id' => $usuario->id,
                    'metodo' => 'actualizar'
                ])?>">Actualizar</a>
                </td>
                <td>
                    <a href="formulario.php?<?php echo http_build_query([
                        'id' => $usuario->id,
                        'metodo' => 'eliminar'
                    ])?>">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>