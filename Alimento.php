<?php
require_once 'Producto.php';

class Alimento extends Producto {
    private $fechaCaducidad;

    public function __construct($nombre, $precio, $cantidad, $fechaCaducidad) {
        parent::__construct($nombre, $precio, $cantidad);
        $this->fechaCaducidad = $fechaCaducidad;
    }

    public function mostrarInformacion() {
        echo "$this->nombre, Fecha de caducidad: $this->fechaCaducidad, Precio: $$this->precio, Cantidad: $this->cantidad <br>";
    }
}
