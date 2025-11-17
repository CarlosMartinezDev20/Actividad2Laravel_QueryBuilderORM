# Actividad 2 - Query Builder y ORM en Laravel

## Objetivo
Adquirir dominio completo en el uso de Query Builder y ORM en Laravel para realizar consultas SQL a una base de datos.

## Descripción
Proyecto de Laravel que implementa un sistema de gestión de usuarios y pedidos. Se crearon migraciones, seeders y un controlador con métodos para ejecutar consultas SQL utilizando Query Builder.

## Base de Datos

### Tabla: usuarios
- `id` - Primary Key
- `nombre` - VARCHAR(100)
- `correo` - VARCHAR(100) UNIQUE
- `telefono` - VARCHAR(20)
- `created_at`, `updated_at`

### Tabla: pedidos
- `id` - Primary Key
- `producto` - VARCHAR(100)
- `cantidad` - INTEGER
- `total` - DECIMAL(10,2)
- `id_usuario` - Foreign Key (usuarios)
- `created_at`, `updated_at`

## Consultas Implementadas

1. **Insertar registros** - 5 usuarios y 10 pedidos insertados mediante seeders
2. **Pedidos por usuario** - Recuperar pedidos del usuario con ID 2
3. **JOIN** - Información de pedidos con nombre y correo de usuarios
4. **Rango de valores** - Pedidos con total entre $100 y $250
5. **LIKE** - Usuarios con nombres que empiezan con "R"
6. **COUNT** - Total de pedidos del usuario con ID 5
7. **ORDER BY** - Pedidos ordenados descendentemente por total
8. **SUM** - Suma total de todos los pedidos
9. **MIN** - Pedido más económico con datos del usuario
10. **GROUP BY** - Pedidos agrupados por usuario

## Instalación

1. Clonar el repositorio
```bash
git clone <url-repositorio>
cd project-querybuilder-orm
```

2. Instalar dependencias
```bash
composer install
```

3. Configurar base de datos en `.env`
```env
DB_CONNECTION=mysql
DB_DATABASE=project_querybuilder_orm
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

4. Ejecutar migraciones y seeders
```bash
php artisan migrate
php artisan db:seed
```

5. Iniciar servidor
```bash
php artisan serve
```

## Rutas Disponibles

Todas las rutas están bajo el prefijo `/consultas`:

- `/consultas/pedidos-usuario-2` - Consulta 2
- `/consultas/pedidos-con-usuarios` - Consulta 3
- `/consultas/pedidos-rango` - Consulta 4
- `/consultas/usuarios-con-r` - Consulta 5
- `/consultas/contar-pedidos-usuario-5` - Consulta 6
- `/consultas/pedidos-ordenados` - Consulta 7
- `/consultas/suma-total` - Consulta 8
- `/consultas/pedido-economico` - Consulta 9
- `/consultas/pedidos-agrupados` - Consulta 10
- `/consultas/todas` - Todas las consultas

## Estructura del Proyecto

```
├── app/Http/Controllers/ConsultasController.php
├── database/
│   ├── migrations/
│   │   ├── create_usuarios_table.php
│   │   └── create_pedidos_table.php
│   └── seeders/
│       ├── UsuariosSeeder.php
│       └── PedidosSeeder.php
└── routes/web.php
```

## Tecnologías
- Laravel 11.x
- MySQL 8.0
- PHP 8.2+
- Query Builder
