<?php
require_once("CrudArticulo.php");
require_once("Articulo.php");

$crud = new CrudArticulo();

$prod = new Articulo(1,"Monitor Samsung","2026-07-01",25,75);

$crud->guardar($prod);

echo json_encode($crud->mostrarProductos());

$prod->descripcion = "Monitor Dell";

$crud->actualizar($prod);

echo json_encode($crud->mostrarProductos());

$crud->eliminar(1);

echo json_encode($crud->mostrarProductos());
?>