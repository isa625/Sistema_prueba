<?php
final class Usuarios extends Conexion
{
    public function encontrar(int $id)
    {
        $sql = "SELECT id,nombre,email,rol FROM usuarios WHERE id=$id";
        $result = $this->cnx->query($sql);
        return $result->fetch_object();
    }

    public function listar()
    {
        $sql = "SELECT id,nombre,email,rol FROM usuarios";
        $result = $this->cnx->query($sql);
        $listado = [];
        while ($usuario = $result->fetch_object()) {
            $listado[] = $usuario;
        }
        return $listado;
    }

    public function crear(object $info)
    {
        $sql = "INSERT INTO usuarios(nombre,email,rol) VALUES 
        (
            '$info->nombre',
            '$info->email',
            '$info->rol'
        )";
        $result = $this->cnx->query($sql);
    }

    public function actualizar(object $info)
    {
        $sql = "UPDATE usuarios SET
        nombre = '$info->nombre',
        email = '$info->email',
        rol = '$info->rol'
        WHERE id=$info->id";
        $result = $this->cnx->query($sql);
        return $this->cnx->affected_rows;
    }

    public function eliminar(object $info)
    {
        $sql = "DELETE FROM usuarios WHERE id=$info->id";
        $result = $this->cnx->query($sql);
        return $this->cnx->affected_rows;
    }
}
