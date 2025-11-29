# SmartCRM

Este es un CRM tipo Kanban utilizando [FilamentPHP](https://github.com/filamentphp/filament/releases), [Filament Shield](https://filamentphp.com/plugins/bezhansalleh-shield), [Flowforge](https://filamentphp.com/plugins/relaticle-flowforge).

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Movie-HD/smartCRM.git && cd smartCRM
```

### 2. Instalar dependencias

```bash
composer install
npm install && npm run build
```

### 3. Configurar el entorno

Copia el archivo de entorno y configura las variables necesarias, y genera la clave de la aplicación:

```bash
cp .env.example .env && php artisan key:generate
```

Edita el archivo `.env` y actualiza las credenciales de la base de datos.

### 4. Create an SQLite database

```bash
touch database/database.sqlite
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate:fresh --seed
```

### 6. Generamos los permisos de Filament Shield

```bash
php artisan shield:generate --all
```

### 7. Create a symlink to the storage

```bash
php artisan storage:link
```

## Licencia

Este proyecto está bajo la licencia MIT.
