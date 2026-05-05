<?php

//Proveedor de configuración de la base de datos (Config Entry Point). Aquí se define la configuración de la conexión.

use App\Infrastructure\Persistence\Config\DataBaseConfig;

return new DataBaseConfig(
    driver: 'mysql',
    host: '127.0.0.1',
    port: 3306,
    username: 'root',
    password: 'root'
);