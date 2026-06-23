# Suplos Licitaciones

Módulo de licitaciones desarrollado en PHP 7+ (sin frameworks), arquitectura MVC, Eloquent ORM standalone, Vue.js 2 y Bootstrap 5.

---

## Requisitos

- PHP 7.4+
- Extensiones PHP habilitadas: `pdo_mysql`, `zip`, `gd`
- MySQL / MariaDB
- Composer

---

## Instalación

### 1. Instalar dependencias

```bash
composer install
```

> Si hay errores de SSL en Windows, ejecutar primero:
> ```bash
> composer config --global secure-http false
> composer install
> ```

### 2. Configurar entorno

```bash
cp .env.example .env
```

Editar `.env` con las credenciales de la base de datos:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=suplos_licitaciones
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Crear la base de datos

En CMD (Windows):
```bash
mysql -u root -p < bd/schema.sql
```

En PowerShell o si mysql no está en el PATH:
```powershell
Get-Content bd/schema.sql | C:\xampp\mysql\bin\mysql.exe -u root -p
```

### 4. Importar catálogo de actividades (UNSPSC)

```bash
php bd/importar_actividades.php
```

Esto inserta ~49.000 registros del clasificador UNSPSC en la tabla `actividades`. Puede tardar unos minutos.

### 5. Iniciar servidor

```bash
php -S localhost:8000 -t public
```

Acceder en: **http://localhost:8000**

---

## Estructura

app/

Controllers/       Controladores MVC (lógica de negocio y validaciones)

Models/            Modelos Eloquent (Oferta, OfertaDocumento, Actividad)

Helpers/           Utilidades (ConsecutivoHelper → O-0001-26)

core/

Router.php         Sistema de rutas propio (GET/POST)

Bootstrap.php      Inicialización de Eloquent y variables de entorno

config/

database.php       Configuración de conexión BD

views/

ofertas/           Vistas PHP + Vue.js (index, create, edit, show)

layout.php         Plantilla base con Bootstrap 5 + Vue 2 + Axios

bd/

schema.sql                        Script SQL con las 3 tablas del sistema

importar_actividades.php          Importación masiva del clasificador UNSPSC

unspcs-clasificador...xlsx        Archivo Excel fuente (49.023 productos)

public/

index.php          Punto de entrada único

uploads/           Documentos PDF/ZIP subidos

---

## Stack Tecnológico

| Capa | Tecnología |
|------|-----------|
| Backend | PHP 7.4+ sin frameworks |
| ORM | Illuminate/Database (Eloquent standalone) |
| Frontend | Vue.js 2.7 + Axios + Bootstrap 5.3 |
| Base de datos | MySQL / MariaDB |
| Importación Excel | PhpOffice/PhpSpreadsheet |

---

## Funcionalidades

- Crear licitación con consecutivo automático `O-0001-26`
- Editar licitación con carga de documentos (PDF o ZIP)
- Listado con filtros por consecutivo, objeto y descripción
- Paginación de 10 registros por página
- Vista de detalle con pestañas (Info, Cronograma, Documentos)
- Exportar listado a Excel desde el backend
- Búsqueda en tiempo real de actividades UNSPSC
- Validaciones en frontend (Vue) y backend (PHP)

---

## Notas

- El archivo `.env` no se incluye en el repo. Usar `.env.example` como base.
- La carpeta `vendor/` no se sube. Ejecutar `composer install` para generarla.
- Los archivos subidos se almacenan en `public/uploads/`.