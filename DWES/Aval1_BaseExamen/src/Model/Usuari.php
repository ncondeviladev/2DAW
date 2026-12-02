<?php

namespace App\Model;

class Usuari
{
    public const ROL_COMERCIAL = 'comercial';
    public const ROL_ADMINISTRADOR = 'administrador';
    public const ROL_GESTOR = 'gestor';

    public function __construct(
        private string $usuari = '',
        private string $contrasenya = '',
        private string $email = '',
        private string $rol = self::ROL_COMERCIAL,
        private ?int $id = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getUsuari(): string
    {
        return $this->usuari;
    }

    public function getRol(): string
    {
        return $this->rol;
    }

    public function getContrasenyaHash(): string
    {
        return $this->contrasenya;
    }


    public function verificarContrasenya(string $contrasenya): bool
    {
        return password_verify($contrasenya, $this->contrasenya);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
