<?php 

//Interfaz que representa el puerto de gestión de los usuarios de base de datos, con los métodos crear, borrar y listar
namespace App\Domain\Port;

use App\Domain\ValueObject\DbUser;

interface UserManagerPort {

//Métodos que deben ser implementados por las clases que gestionen los usuarios (Adaptadores para MySQL, MariaDB, PostgreSQL, MongoDB...).
    public function create(DbUser $user): void;

    public function delete(string $username, string $host): void;

    public function list(): array;
}