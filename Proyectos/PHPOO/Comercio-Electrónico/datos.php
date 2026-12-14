<?php
declare(strict_types=1);
require_once __DIR__ . '/src/Tienda.php';

function crearTienda(): Tienda
{
    $t = new Tienda('TechAstur Shop');
    $info = new Categoria(1, 'Informática');
    $libros = new Categoria(2, 'Libros');
    $t->anadirCategoria($info);
    $t->anadirCategoria($libros);
    $t->anadirProducto(new Producto(1, 'Portátil 15"', 'Intel Core i5, 16 GB RAM, SSD 512 GB', 549.00, $info, 5));
    $t->anadirProducto(new Producto(2, 'Ratón inalámbrico', 'Ratón óptico 2,4 GHz', 12.35, $info, 40));
    $t->anadirProducto(new Producto(3, 'Monitor 27"', 'QHD IPS 75 Hz', 199.90, $info, 8));
    $t->anadirProducto(new Producto(4, 'PHP 8 desde cero', 'Libro de programación en PHP', 28.85, $libros, 12, Producto::IVA_SUPERREDUCIDO));
    $t->anadirProducto(new Producto(5, 'Patrones de diseño', 'Libro de arquitectura de software', 35.58, $libros, 3, Producto::IVA_SUPERREDUCIDO));
    $t->anadirCupon(new Cupon('DWES10', 10, '2027-06-30'));
    $t->registrar(new Cliente('cliente@ejemplo.com', 'cliente1234', 'Cliente de prueba', 'C/ Uría 1, 33003 Oviedo'));
    $t->registrar(new Administrador('admin@ejemplo.com', 'admin12345', 'Administración'));
    return $t;
}
