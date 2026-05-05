<?php
//Implementación de la interfaz del puerto de gestión de usuarios de base de datos para MariaDB, usando PDO para ejecutar consultas. En este caso, la implementación es similar a la de MySQL, pero se puede adaptar si hay diferencias específicas en los comandos SQL o en la conexión.

namespace App\Infrastructure\Persistence\MariaDB;
use App\Domain\Port\UserManagerPort;
use App\Domain\ValueObject\DbUser;
use PDO;

final class MariaDBUserManager implements UserManagerPort {
    public function __construct(private PDO $pdo) {}

    public function create(DbUser $user): void
    {
        // implementación específica si difiere de MySQL
    }

    public function delete(string $username, string $host): void
    {
        $this->pdo->exec("DROP USER IF EXISTS '$username'@'$host'");
    }

    public function list(): array
    {
        return $this->pdo
            ->query("SELECT User, Host FROM mysql.user")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}