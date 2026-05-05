<?php 
//Define la clase que representa el servicio de usuario, que utiliza el puerto de gestión de usuarios para crear, borrar y listar usuarios.
namespace App\Application; //

use App\Domain\Port\UserManagerPort;
use App\Domain\ValueObject\DbUser;

final class UserService {

    //Constructor de clase que recibe la instancia del puerto de gestión de usuarios.
    public function __construct(
        private UserManagerPort $userManager
    ) {}

    //Métodos del servicio del usuario que delegan las operaciones al puerto de gestión de usuarios.
    public function createUser(DbUser $user): void
    {
        $this->userManager->create($user);
    }

    public function deleteUser(string $username, string $host): void
    {
        $this->userManager->delete($username, $host);
    }

    public function listUsers(): array
    {
        return $this->userManager->list();
    }
}