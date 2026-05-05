<?php

//Implementación de la interfaz del puerto de gestión de usuarios de base de datos para MongoDB, utilizando el cliente oficial de MongoDB

namespace App\Infrastructure\Persistence\MongoDB;

use App\Domain\Port\UserManagerPort;
use App\Domain\ValueObject\DbUser;
use MongoDB\Client;

final class MongoDBUserManager implements UserManagerPort {
    private $db;

    public function __construct(private Client $client)
    {
        $this->db = $client->selectDatabase('admin');
    }

    public function create(DbUser $user): void
    {
        $roles = array_map(fn($priv) => [
            'role' => strtolower($priv),
            'db'   => 'admin'
        ], $user->privileges());

        $this->db->command([
            'createUser' => $user->username(),
            'pwd'        => $user->password(),
            'roles'      => $roles
        ]);
    }

    public function delete(string $username, string $host): void
    {
        // host no aplica en Mongo
        $this->db->command([
            'dropUser' => $username
        ]);
    }

    public function list(): array
    {
        $result = $this->db->command(['usersInfo' => 1])->toArray();

        return array_map(fn($user) => [
            'user'  => $user->user,
            'roles' => $user->roles
        ], $result[0]->users ?? []);
    }
}