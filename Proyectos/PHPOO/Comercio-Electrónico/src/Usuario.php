<?php
declare(strict_types=1);

abstract class Usuario
{
    private string $passwordHash;

    public function __construct(private string $email, string $password, private string $nombre)
    {
        $this->setEmail($email);
        $this->setPassword($password);
    }

    abstract public function getRol(): string;

    public function getEmail(): string { return $this->email; }
    public function getNombre(): string { return $this->nombre; }

    public function setNombre(string $nombre): void { $this->nombre = $nombre; }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException("Email no válido: $email");
        $this->email = strtolower($email);
    }

    public function setPassword(string $password): void
    {
        if (strlen($password) < 8) throw new InvalidArgumentException("La contraseña debe tener al menos 8 caracteres");
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function verificarPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
