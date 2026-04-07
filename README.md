# Sistema de Gestión de Clientes

Sistema desarrollado en **Laravel 10** para la gestión de clientes, incluyendo tipos de documentos, contribuyentes, actividades económicas, departamentos y municipios.

## Requisitos previos

- PHP 8.2 o superior
- Composer
- MySQL 5.7 o superior
- Servidor web (Laravel Herd, XAMPP, Valet o artisan serve)

## Instalación

Clonar el repositorio e instalar dependencias:

```bash
git clone https://github.com/tu-usuario/tu-repositorio.git
cd tu-repositorio
composer install
#Configurar el archivo de entorno y generar la clave de la aplicación:

cp .env.example .env
php artisan key:generate

#Editar el archivo .env con los datos de conexión a la base de datos MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=facturasmart
DB_USERNAME=root
DB_PASSWORD=

#Ejecutar migraciones y seeders para crear las tablas y los datos de ejemplo:
php artisan migrate --seed

#Iniciar el servidor de desarrollo:
php artisan serve 
``` 
