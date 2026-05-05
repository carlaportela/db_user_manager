<?php
//Implementación de la interfaz del puerto de gestión de usuarios para PostgreSQL.

namespace App\Infrastructure\Persistence\PostgreSQL;

use App\Domain\Port\UserManagerPort;
use App\Domain\ValueObject\DbUser;
use PDO;

final class PostgreSQLUserManager implements UserManagerPort
{
    public function __construct(private PDO $pdo) {}

    public function create(DbUser $user): void
    {
        $username = $this->escape($user->username());

        // Crear rol con login
        $sql = "CREATE ROLE \"$username\" WITH LOGIN PASSWORD :password";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'password' => $user->password()
        ]);

        // Aplicar privilegios (simplificado)
        foreach ($user->privileges() as $priv) {
            $this->applyPrivilege($username, $priv);
        }
    }

    public function delete(string $username, string $host): void
    {
        $username = $this->escape($username);

        $this->pdo->exec("DROP ROLE IF EXISTS \"$username\"");
    }

    public function list(): array
    {
        return $this->pdo
            ->query("SELECT rolname FROM pg_roles")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    private function applyPrivilege(string $username, string $priv): void
    {
        // Mapear privilegios tipo MySQL → PostgreSQL
        $map = [
            'SELECT' => 'CONNECT',
            'INSERT' => 'CONNECT',
            'UPDATE' => 'CONNECT',
            'DELETE' => 'CONNECT',
            'ALL PRIVILEGES' => 'ALL'
        ];

        $priv = strtoupper($priv);

        if (!isset($map[$priv])) {
            return;
        }

        if ($map[$priv] === 'ALL') {
            $this->pdo->exec("ALTER ROLE \"$username\" WITH SUPERUSER");
        } else {
            // Ejemplo básico: acceso a base de datos
            $this->pdo->exec("GRANT CONNECT ON DATABASE postgres TO \"$username\"");
        }
    }

    private function escape(string $value): string
    {
        return str_replace('"', '""', $value);
    }
}