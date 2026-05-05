<?php

//Clase que representa un usuario de base de datos con sus atributos y métodos de acceso a los mismos.
namespace App\Domain\ValueObject;

final class DbUser {
    //Constructor que inicializa los atributos del usuario de base de datos y que valida que el nombre de usuario no esté vacío
    public function __construct(
        private string $username,
        private string $host,
        private string $password,
        private array $privileges
    ) {
        if (empty($username)) {
            throw new \InvalidArgumentException("Username vacío");
        }
    }

    //Métodos de acceso para obtener los atributos del usuario de base de datos
    public function username(): string { return $this->username; }
    public function host(): string { return $this->host; }
    public function password(): string { return $this->password; }
    public function privileges(): array { return $this->privileges; }
}