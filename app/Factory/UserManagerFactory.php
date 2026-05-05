<?php
//Factory que crea instancias del puerto de gestión de usuarios según la configuración de la base de datos, utilizando el patrón match para seleccionar la implemetación adecuada a cada gestor de base de datos (driver).

namespace App\Infrastructure\Factory;

use App\Domain\Port\UserManagerPort;
use MongoDB\Client;
use App\Infrastructure\Persistence\MariaDB\MariaDBUserManager;
use App\Infrastructure\Persistence\MySQL\MySQLUserManager;
use App\Infrastructure\Persistence\MongoDB\MongoDBUserManager;
use App\Infrastructure\Persistence\PostgreSQL\PostgreSQLUserManager;
use App\Infrastructure\Persistence\Config\DatabaseConfig;
use PDO;

final class UserManagerFactory {
    
    public static function create(DatabaseConfig $config): UserManagerPort {
        return match ($config->driver()) {

            'mysql' => new MySQLUserManager(
                new PDO(
                    "mysql:host={$config->host()};port={$config->port()}",
                    $config->username(),
                    $config->password(),
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                )
            ),

            'mariadb' => new MariaDBUserManager(
                new PDO(
                    "mysql:host={$config->host()};port={$config->port()}",
                    $config->username(),
                    $config->password(),
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                )
            ),

            'postgresql' => new PostgreSQLUserManager(
                new PDO(
                    "pgsql:host={$config->host()};port={$config->port()};dbname=postgres",
                    $config->username(),
                    $config->password(),
                    [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
                )
            ),

            'mongodb' => new MongoDBUserManager(
                new Client(
                    "mongodb://{$config->host()}:{$config->port()}"
                )
            ),

            default => throw new \RuntimeException("Driver no soportado")
        };
    }
}