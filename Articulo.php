<?php
class Articulo
{
    public $idproducto;
    public $descripcion;
    public $fecha_adquisicion;
    public $cantidad;
    public $precio;

    public function __construct($idproducto,$descripcion,$fecha_adquisicion,$cantidad,$precio)
    {
        $this->idproducto = $idproducto;
        $this->descripcion = $descripcion;
        $this->fecha_adquisicion = $fecha_adquisicion;
        $this->cantidad = $cantidad;
        $this->precio = $precio;
    }

    public function getTotal()
    {
        return $this->cantidad * $this->precio;
    }
}
?>