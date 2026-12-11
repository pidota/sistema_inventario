# Sistema de inventario municipal

Aplicación web en **Laravel 12** (PHP 8.2+) para inventario patrimonial: bienes físicos e intangibles, oficinas, bodega, órdenes de compra, etiquetas QR, reportes y flujos de traspaso/baja.

Repositorio: [github.com/pidota/sistema_inventario](https://github.com/pidota/sistema_inventario)

---

## Requisitos del servidor

| Componente | Versión recomendada |
|------------|---------------------|
| PHP | 8.2 o superior |
| Extensiones PHP | `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml` (y `gd` o `imagick` si procesa imágenes de productos) |
| Base de datos | MySQL 8+ / MariaDB 10.6+ (producción) |
| Composer | 2.x |
| Node.js + npm | Solo si compila assets front-end (`npm run build`) |
| Servidor web | Apache con `mod_rewrite` o Nginx |

En desarrollo local puede usarse SQLite; en otro servidor de producción use **MySQL/MariaDB**.

---

## Instalación en un servidor nuevo

### 1. Obtener el código

```bash
git clone https://github.com/pidota/sistema_inventario.git
cd sistema_inventario
```

### 2. Dependencias PHP

```bash
composer install --no-dev --optimize-autoloader
```

En entorno de desarrollo omita `--no-dev`.

### 3. Archivo de entorno

```bash
cp .env.example .env
php artisan key:generate
```

Edite `.env` según la sección [Configuración de `.env`](#configuración-de-env) más abajo.

### 4. Base de datos

Cree la base y el usuario en MySQL, por ejemplo:

```sql
CREATE DATABASE sistema_inventario CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'inv_app'@'localhost' IDENTIFIED BY 'contraseña_segura';
GRANT ALL PRIVILEGES ON sistema_inventario.* TO 'inv_app'@'localhost';
FLUSH PRIVILEGES;
```

Ejecute migraciones (y seeders solo si parte de cero):

```bash
php artisan migrate --force
# Opcional — solo instalación vacía de prueba:
# php artisan db:seed --force
```

### 5. Almacenamiento y permisos

```bash
php artisan storage:link
chmod -R ug+rwx storage bootstrap/cache
```

El usuario del proceso PHP (por ejemplo `www-data`) debe poder escribir en `storage/` y `bootstrap/cache/`.

### 6. Assets (Vite / Tailwind)

Si el servidor no trae la carpeta `public/build` precompilada:

```bash
npm ci
npm run build
```

### 7. Cachés de configuración (producción)

```bash
php artisan config:cache
php artisan view:cache
```

**Importante:** en este proyecto desplegado en **subcarpeta** (p. ej. `/sistema_inventario/public`), **no** ejecute `php artisan route:cache` hasta validar que todas las URLs responden bien. Si hay errores 404 o redirecciones incorrectas, use:

```bash
php artisan route:clear
```

### 8. Document root del servidor web

El punto de entrada HTTP debe ser la carpeta **`public/`**, no la raíz del repositorio.

- **Apache (subcarpeta):** el proyecto incluye `.htaccess` en la raíz que redirige hacia `public/`. Ajuste la ruta `/sistema_inventario` si instala en otro directorio (ver más abajo).
- **Nginx:** ejemplo mínimo:

```nginx
root /var/www/ejemplo/sistema_inventario/public;
index index.php;

location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    include fastcgi_params;
}
```

---

## Configuración de `.env`

Copie `.env.example` a `.env`. Variables más relevantes para un **servidor distinto** al actual:

### Aplicación

```dotenv
APP_NAME="Inventario municipal"
APP_ENV=production
APP_KEY=base64:...          # generado con php artisan key:generate
APP_DEBUG=false
APP_URL=https://midominio.cl/sistema_inventario/public
```

| Variable | Uso |
|----------|-----|
| `APP_NAME` | Nombre en correos y títulos. |
| `APP_ENV` | `production` en servidor real. |
| `APP_DEBUG` | **`false` en producción** (nunca `true` en internet). |
| `APP_URL` | URL pública **completa** hasta `public`, **sin barra final**. Laravel genera enlaces, QR y redirecciones con este valor (`URL::forceRootUrl` en `AppServiceProvider`). |

**Ejemplos de `APP_URL`:**

| Escenario | Valor |
|-----------|--------|
| Subcarpeta (como Chépica) | `https://munichepica.cl/sistema_inventario/public` |
| Dominio dedicado | `https://inventario.midominio.cl` |
| Raíz del vhost | `https://inventario.midominio.cl` (si `public` es el document root) |

Si los QR o el login redirigen al dominio equivocado, revise primero `APP_URL`.

### Idioma (opcional)

```dotenv
APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_CL
```

### Base de datos (producción)

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_inventario
DB_USERNAME=inv_app
DB_PASSWORD=contraseña_segura
```

Comente o elimine la configuración SQLite del ejemplo si no la usa.

### Sesión, caché y colas

El proyecto usa por defecto almacenamiento en base de datos:

```dotenv
SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Tras `php artisan migrate`, existen las tablas `sessions`, `cache`, `jobs`. Para colas en segundo plano:

```bash
php artisan queue:work --sleep=3 --tries=3
```

Configure un supervisor/systemd en producción si depende de trabajos en cola.

### Correo (notificaciones)

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.ejemplo.cl
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=inventario@midominio.cl
MAIL_FROM_NAME="${APP_NAME}"
```

Con `MAIL_MAILER=log` los mensajes solo se registran en `storage/logs` (útil para pruebas).

### Vida útil de productos (opcional)

Definidas en `config/vida_util.php`:

```dotenv
VIDA_UTIL_DIAS_AVISO=30
VIDA_UTIL_DIAS_CRITICO=7
VIDA_UTIL_DIAS_POR_VENCER_REPORTE=365
VIDA_UTIL_AUTO_MARCAR=true
VIDA_UTIL_NOTIFICAR=true
VIDA_UTIL_REPORTES_AUTO=false
VIDA_UTIL_HORARIO_REVISION=09:00
```

### Archivos / imágenes de productos

Por defecto se guardan en disco `public` (`storage/app/public`). Tras `php artisan storage:link`, la URL pública es `{APP_URL}/storage/...`.

---

## Ajustar instalación en subcarpeta (Apache)

Si no usa la ruta `/sistema_inventario`, edite el `.htaccess` de la **raíz del proyecto** y reemplace el segmento por su ruta, por ejemplo `/inventario`:

```apache
RewriteCond %{REQUEST_URI} ^/inventario/?$
RewriteRule ^(.*)$ /inventario/public [R=301,L]
```

`APP_URL` debe coincidir con la URL real que ven los usuarios.

---

## Trasladar desde un servidor ya en producción

1. En el servidor **origen:** exporte la base de datos (`mysqldump`).
2. Copie `storage/app/public` (imágenes y archivos subidos) al nuevo servidor.
3. En el **destino:** clone el repo, configure `.env`, importe el dump, ejecute `php artisan storage:link` y permisos.
4. **No copie** el `.env` del origen al repositorio Git; créelo manualmente en el nuevo host.
5. Si cambia dominio o ruta, actualice **`APP_URL`** y pruebe login y un QR de producto.

---

## Usuarios y roles

Los roles institucionales se crean con:

```bash
php artisan db:seed --class=RolesSeeder
```

El `DatabaseSeeder` de ejemplo crea un usuario de prueba; en producción cree usuarios reales desde el panel o con tinker, asignando roles (`admin`, `encargado_inventario`, `funcionario`, etc.).

---

## Comandos útiles

```bash
php artisan migrate:status
php artisan optimize:clear          # limpia cachés si algo falla tras cambiar .env
php artisan route:list
```

---

## Seguridad

- No suba `.env` a Git (ya está en `.gitignore`).
- `APP_DEBUG=false` en producción.
- Restrinja permisos de `.env` (`chmod 640`).
- Use HTTPS en `APP_URL` cuando el sitio sea público.

---

## Licencia

Código de aplicación bajo licencia [MIT](https://opensource.org/licenses/MIT) (framework Laravel y dependencias con sus propias licencias).