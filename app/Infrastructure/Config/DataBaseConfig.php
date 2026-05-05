<?php
//Clase que representa la conexión a la base de datos, con atributos, métodos de acceso y validación.
namespace App\Infrastructure\Persistence\Config;

final class DatabaseConfig {
    public function __construct(
        private string $driver,
        private string $host,
        private int $port,
        private string $username,
        private string $password
    ) {
        $this->validate();
    }

    //Método de validación que verifica que el driver no esté vacío y que el puerto sea un número positivo,
    private function validate(): void
    {
        if (empty($this->driver)) {
            throw new \InvalidArgumentException("Driver requerido");
        }

        if ($this->port <= 0) {
            throw new \InvalidArgumentException("Puerto inválido");
        }
    }

    //Métodos de acceso a los atributos de la clase.
    public function driver(): string { return $this->driver; }
    public function host(): string { return $this->host; }
    public function port(): int { return $this->port; }
    public function username(): string { return $this->username; }
    public function password(): string { return $this->password; }
}