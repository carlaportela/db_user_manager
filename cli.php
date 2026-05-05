<?php

//Punto de entrada para la aplicación CLI. Aquí se cargan las dependencias, se configura el gestor de usuarios y se inicia la consola.

require 'vendor/autoload.php';

use App\Application\UserService;
use App\Domain\ValueObject\DbUser;
use App\Infrastructure\Factory\UserManagerFactory;

$config = require 'config/database.php';

$userManager = UserManagerFactory::create($config);

$service = new UserService($userManager);

while (true) {
    echo "\n1. Crear usuario\n2. Eliminar usuario\n3. Listar\n4. Salir\n";

    $opt = readline("Opción: ");

    try {
        switch ($opt) {

            case 1:
                $user = new DbUser(
                    readline("Usuario: "),
                    readline("Host: "),
                    readline("Password: "),
                    explode(',', readline("Privilegios: "))
                );

                $service->createUser($user);
                echo "Usuario creado\n";
                break;

            case 2:
                $service->deleteUser(
                    readline("Usuario: "),
                    readline("Host: ")
                );
                echo "Usuario eliminado\n";
                break;

            case 3:
                print_r($service->listUsers());
                break;

            case 4:
                exit;
        }

    } catch (Throwable $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}