<?php
abstract class Producto {
    protected $nombre;
    protected $precio;
    protected $cantidad;

    public function __construct($nombre, $precio, $cantidad) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->cantidad = $cantidad;
    }

    // Método abstracto para polimorfismo
    abstract public function mostrarInformacion();
}
