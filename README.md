# Mini Practica: Viajes para ti

Web desarrollada en **PHP** y **Symfony**, con una interfaz responsive basada en **Bootstrap** para la gestión de proveedores del departamento de contabilidad.

## Instalación y Configuración

**Instalar la dependencias**
```bash
composer install
```

**Levantar la BD MySQL*
```bash
docker-compose up -d
```

**Crear la BD y ejecutar las migraciones suyas**
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

**Limpiar la cache**
```bash
php bin/console cache:clear
```

** Ejecución del proyecto**
```bash
php -S 127.0.0.1:8000 -t public
```

URL: http://127.0.0.1:8000/provider/
