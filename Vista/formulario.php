<?php
include "../Datos/Conexion.php";
include "../Datos/Usuarios.php";

$s = new Usuarios();

if ($_POST) {
    $accion = $_POST['metodo'];
    unset($_POST['metodo']);
    call_user_func([$s,$accion],(object) $_POST);
    header("location:index.php");
}

$usuario = $s->encontrar($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?? 0;?>">
        <input type="hidden" name="metodo" value="<?php echo $_GET['metodo'] ?? "crear";?>">
        Nombre:
        <input type="text" name="nombre" id="" value="<?php echo $usuario?->nombre?>">
        <br>
        Email:
        <input type="text" name="email" id="" value="<?php echo $usuario?->email?>">
        <br>
        Rol:
        <input type="text" name="rol" id="" value="<?php echo $usuario?->rol?>">
        <br>
        <input type="submit" value="<?php echo $_GET['metodo'] ?? 'crear'?>">
    </form>
</body>
</html>