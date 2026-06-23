# Suplos Licitaciones — Prueba FullStack PHP

## Requisitos
- PHP 7.4+
- MySQL / MariaDB
- Composer

## Instalación

```bash
# 1. Instalar dependencias
composer install

# 2. Configurar entorno
cp .env.example .env
# Editar .env con tus credenciales de BD

# 3. Crear la base de datos
mysql -u root -p < bd/schema.sql

# 4. Levantar servidor local
php -S localhost:8000 -t public
```

## Estructura
```
app/Controllers/   Controladores MVC
app/Models/        Modelos Eloquent
app/Helpers/       Utilidades (consecutivo)
core/              Router y Bootstrap
views/             Vistas PHP + Vue.js
bd/                Script SQL
public/            Punto de entrada + assets
```
