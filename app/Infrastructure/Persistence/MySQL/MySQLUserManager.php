<?php

//Implementación de la interfaz del puerto de gestión de usuarios de base de datos para MySQL.
namespace App\Infrastructure\Persistence\MySQL;

use App\Domain\Port\UserManagerPort;
use App\Domain\ValueObject\DbUser;
use PDO;

final class MySQLUserManager implements UserManagerPort {
    public function __construct(private PDO $pdo) {}

    public function create(DbUser $user): void
    {
        $username = $this->escape($user->username());
        $host = $this->escape($user->host());

        $sql = "CREATE USER '$username'@'$host' IDENTIFIED BY :password";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'password' => $user->password()
        ]);

        foreach ($user->privileges() as $priv) {
            $this->pdo->exec(
                "GRANT $priv ON *.* TO '$username'@'$host'"
            );
        }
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

    private function escape(string $value): string
    {
        return str_replace("'", "''", $value);
    }
}