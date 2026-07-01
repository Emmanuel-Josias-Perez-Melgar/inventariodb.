<?php
require_once("conexion.php");

class CrudArticulo extends Conexion
{
    public function guardar($articulo)
    {
        $total = $articulo->getTotal();

        $sql = "INSERT INTO articulo
        (descripcion,fecha_adquisicion,cantidad,precio,total)
        VALUES(
        '$articulo->descripcion',
        '$articulo->fecha_adquisicion',
        $articulo->cantidad,
        $articulo->precio,
        $total
        )";
        
        return $this->conexion->query($sql);
    }

    public function mostrarProductos()
    {
        $datos = [];

        $sql = "SELECT * FROM articulo";

        $resultado = $this->conexion->query($sql);

        while($fila = $resultado->fetch_assoc()){
            $datos[] = $fila;
        }
        return $datos;
    }

    public function actualizar($articulo)
    {
        $total = $articulo->getTotal();

        $sql = "UPDATE articulo SET
        descripcion='$articulo->descripcion',
        fecha_adquisicion='$articulo->fecha_adquisicion',
        cantidad=$articulo->cantidad,
        precio=$articulo->precio,
        total=$total
        WHERE idproducto=$articulo->idproducto";

        return $this->conexion->query($sql);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM articulo WHERE idproducto=$id";

        return $this->conexion->query($sql);
    }
}
?>