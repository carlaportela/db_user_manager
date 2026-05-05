<h1>DB User Manager</h1>

<p align="center">
        <img src="https://img.shields.io/badge/Status-Finalizado-success"/>
        <img src="https://img.shields.io/badge/Architecture-Hexagonal-blue"/>
        <img src="https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white"/>
        <img src="https://img.shields.io/badge/Design-SOLID-green"/>
        <img src="https://img.shields.io/badge/Interface-CLI-lightgrey"/>
        <img src="https://img.shields.io/badge/Support-Multi--Database-orange"/>
        <img src="https://img.shields.io/badge/License-MIT-yellow"/>
</p>

Aplicación CLI desarrollada en **PHP** para gestionar usuarios en distintos sistemas de bases de datos (**MySQL, MariaDB, PostgreSQL y MongoDB**) utilizando **arquitectura hexagonal**, **POO** y principios **SOLID**.

---

## 🎯 Objetivo

Proveer una herramienta extensible y desacoplada para:

* Crear usuarios en distintos motores de base de datos
* Eliminar usuarios existentes
* Listar usuarios del sistema
* Soportar múltiples gestores mediante adapters intercambiables

---

## 🧠 Arquitectura

El proyecto implementa **Arquitectura Hexagonal (Ports & Adapters)**:

```text
CLI → carga config/database.php
        ↓
Application (Casos de uso)
        ↓
Domain (Core del negocio)
        ↓
Infrastructure (Adapters + Configuración)
```

---

## 📦 Estructura del proyecto

```plaintext
app/
├── Domain/
│   └── ValueObject/
│       └── DbUser.php
│
├── Application/
│   └── UserService.php
│
├── Infrastructure/
│   ├── Config/
│   │   └── DatabaseConfig.php
│   │
│   ├── Persistence/
│   │   ├── MySQL/
│   │   ├── MariaDB/
│   │   ├── PostgreSQL/
│   │   └── MongoDB/
│   │
│   └── Factory/
│       └── UserManagerFactory.php
│
config/
cli.php
```

---

## 🧩 Separación de responsabilidades

### 🟢 Domain

Contiene únicamente lógica de negocio:

* `DbUser` → Representa un usuario de base de datos (VO del dominio)

👉 No conoce nada de MySQL, MongoDB, etc.

---

### 🔵 Infrastructure

Contiene detalles técnicos:

* `DatabaseConfig` → Configuración de conexión (host, puerto, driver…)
* Adapters por cada motor de base de datos
* Factory para resolver implementaciones

👉 Aquí vive todo lo dependiente de tecnología

---

## ⚙️ Tecnologías utilizadas

* PHP 8.1+
* PDO (MySQL, MariaDB, PostgreSQL)
* MongoDB PHP Extension + Library
* Composer (PSR-4 autoload)
* PHPUnit (testing)

---

## 🚀 Instalación

### 1. Clonar repositorio

```bash
git clone <repo-url>
cd db-user-manager
```

---

### 2. Instalar dependencias

```bash
composer install
```

---

### 3. Configurar base de datos

Editar:

```bash
config/database.php
```

Ejemplo:

```php
use App\Infrastructure\Config\DatabaseConfig;

return new DatabaseConfig(
    driver: 'mysql',
    host: '127.0.0.1',
    port: 3306,
    username: 'root',
    password: 'root'
);
```

---

## 🔌 Requisitos por gestor

### 🟦 MySQL / MariaDB

* Extensión `pdo_mysql`

---

### 🟪 PostgreSQL

* Extensión `pdo_pgsql`

---

### 🟩 MongoDB

* Extensión `ext-mongodb`
* Librería `mongodb/mongodb`

```bash
composer require mongodb/mongodb
```

---

## ▶️ Uso

```bash
php cli.php
```

---

### 📋 Menú

```text
1. Crear usuario
2. Eliminar usuario
3. Listar usuarios
4. Salir
```

---

## 🔄 Soporte multi-base de datos

El sistema utiliza un **Factory Pattern** para resolver dinámicamente el adapter:

```php
UserManagerFactory::create($config);
```

Cada implementación sigue el contrato:

```php
UserManagerPort
```

---

## ⚠️ Diferencias entre motores

| Feature     | MySQL/MariaDB | PostgreSQL          | MongoDB |
| ----------- | ------------- | ------------------- | ------- |
| Usuario     | user@host     | role                | user    |
| Host        | ✔             | ❌                   | ❌       |
| Privilegios | GRANT         | GRANT + ROLE        | roles   |
| Modelo      | Relacional    | Relacional avanzado | NoSQL   |

---

## 🧠 Principios aplicados

* Single Responsibility Principle (SRP)
* Open/Closed Principle (OCP)
* Liskov Substitution Principle (LSP)
* Interface Segregation Principle (ISP)
* Dependency Inversion Principle (DIP)

---

## 🔒 Seguridad

* Validación de inputs
* Escape de identificadores SQL
* Uso de `DROP IF EXISTS`
* Manejo de errores con excepciones

---

## 🧪 Testing

```bash
composer test
```

Incluye:

* Unit tests
* Mocking de interfaces (`UserManagerPort`)

---

## 🚀 Extensibilidad

Para añadir un nuevo gestor:

1. Crear adapter en `Infrastructure/Persistence`
2. Implementar `UserManagerPort`
3. Registrar en `UserManagerFactory`

---

## 📌 Mejoras futuras

## 📌 Mejoras futuras

El proyecto está diseñado para ser extensible. A continuación se listan posibles evoluciones, ordenadas por impacto y complejidad:

---

### ⚙️ Gestión de configuración avanzada

Actualmente la configuración se define en `config/database.php`.

Posibles mejoras:

* Soporte para variables de entorno (`.env`)
* Implementación de un **Config Loader desacoplado** (ENV / JSON / YAML)
* Configuración por entornos (dev, test, prod)

---

### 🧱 Inyección de dependencias (DI Container)

Actualmente las dependencias se resuelven manualmente mediante factories.

Mejora:

* Introducir un contenedor de dependencias
* Resolver automáticamente:

  * Configuración
  * Factories
  * Servicios

👉 Permite escalar el proyecto y reducir acoplamiento

---

### 🖥️ CLI más avanzada

La CLI actual es básica.

Mejoras:

* Integración con Symfony Console
* Comandos estructurados (`create:user`, `list:users`, etc.)
* Soporte para argumentos y flags
* Mejor UX en terminal

---

### 🐳 Dockerización

Actualmente depende del entorno local.

Mejoras:

* Dockerizar:

  * PHP
  * MySQL / PostgreSQL / MongoDB
* Crear `docker-compose`

👉 Facilita:

* onboarding
* testing
* despliegue

---

### 🧪 Testing avanzado

Actualmente puedes tener tests básicos.

Evolución:

* Tests de integración por cada motor de base de datos
* Uso de mocks para `UserManagerPort`
* Test containers (bases de datos reales en testing)

---

### 🔐 Seguridad y credenciales

Mejoras:

* Evitar credenciales en texto plano
* Uso de variables de entorno seguras
* Rotación de credenciales
* Validación más estricta de inputs CLI

---

### 🧩 Modelo de permisos unificado (RBAC)

Actualmente cada motor gestiona privilegios de forma distinta.

Mejora:

* Crear una abstracción común de roles/permisos
* Traducir a cada motor (MySQL, PostgreSQL, MongoDB)

👉 Esto es un reto de diseño interesante

---

### 🌐 Exponer como API

Convertir la lógica en un servicio HTTP:

* API REST o GraphQL
* Reutilizar Application + Domain
* CLI como cliente

---

### 📊 Logging y observabilidad

Añadir:

* Logging con Monolog
* Registro de operaciones (auditoría)
* Manejo centralizado de errores

---

### ⚡ Optimización y rendimiento

* Pool de conexiones
* Reutilización de conexiones
* Lazy loading de adapters

---

### 🧭 Mejora de arquitectura

* Separar `ConnectionFactory` de `UserManagerFactory`
* Introducir DTOs en capa Application
* Refinar Value Objects (Username, Password, etc.)

---

### 🚀 Preparación para producción

* CI/CD (GitHub Actions)
* Análisis estático (PHPStan / Psalm)
* Code style (PHP-CS-Fixer)

---

### 📚 Documentación técnica

* Diagramas de arquitectura (C4)
* Ejemplos de uso por cada gestor
* Guía para añadir nuevos adapters

---

## 👩‍💻 Autor

**Carla Portela Ubeira**

---

## 📄 Licencia

MIT
