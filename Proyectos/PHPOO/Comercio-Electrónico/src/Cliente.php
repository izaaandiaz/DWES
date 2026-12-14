<?php
declare(strict_types=1);
require_once __DIR__ . '/Usuario.php';

class Cliente extends Usuario
{
    /** @var Pedido[] */
    private array $pedidos = [];

    public function __construct(string $email, string $password, string $nombre, private string $direccion, private string $telefono = '')
    {
        parent::__construct($email, $password, $nombre);
    }

    public function getRol(): string { return 'cliente'; }
    public function getDireccion(): string { return $this->direccion; }
    public function getTelefono(): string { return $this->telefono; }
    public function getPedidos(): array { return $this->pedidos; }

    public function setDireccion(string $direccion): void { $this->direccion = $direccion; }
    public function setTelefono(string $telefono): void { $this->telefono = $telefono; }

    public function anadirPedido(Pedido $pedido): void { $this->pedidos[] = $pedido; }
}
