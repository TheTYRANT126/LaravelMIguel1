# Merazcito

Proyecto académico de inventario y ventas desarrollado con Laravel. Incluye productos, clientes, proveedores, usuarios y registro de ventas.

## Instalación en XAMPP

Se requiere PHP 8.2 o superior, Composer y MySQL. Inicia MySQL desde el panel de XAMPP y crea una base de datos vacía llamada `despensa_miguel` en phpMyAdmin.

En una terminal, dentro de la carpeta del proyecto, ejecuta:

```bat
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Abre la dirección que muestre el último comando. Si tu MySQL usa un puerto, usuario o contraseña diferente, modifica `DB_PORT`, `DB_USERNAME` y `DB_PASSWORD` en `.env` antes de ejecutar las migraciones. No es necesario importar un archivo SQL ni instalar npm para usar las pantallas actuales.

## Acceso de demostración

| Perfil | Correo | Contraseña |
| --- | --- | --- |
| Administrador | adminMiguel@gmail.com | qweasd123 |
| Usuario | ruben@gmail.com | qweasd123 |

También puedes iniciar sesión con los nombres `admin` y `ruben`. Estas cuentas son para uso académico local.

El archivo `.env`, las dependencias de Composer y la base de datos local no se suben al repositorio. Las migraciones y el seeder crean la estructura y los datos iniciales en cada instalación.
