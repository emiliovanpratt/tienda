# Mini Framework PHP

Este es un **mini-framework PHP** estilo Laravel, construido con PHP puro y PSR-4. Incluye **Router, Controlador base, vistas y .env** para configuración de entorno.

---

## **Requisitos**

- PHP 8 o superior  
- Composer  
- Servidor web (opcional: Apache/Nginx) o servidor integrado de PHP

---

## **Estructura del proyecto**

```
mi-framework/
├── app/
│   ├── Controllers/       # Controladores
│   ├── Helpers/           # Funciones globales
│   └── Models/            # Modelos de datos
├── config/
│   ├── env/env.php        # Carga variables .env y define constantes
│   └── app.php            # Configuración en array (opcional)
├── core/
│   └── Router.php          # Router principal
├── public/
│   └── index.php           # Punto de entrada
├── resources/
│   └── views/              # Plantillas y layouts
├── routes/
│   └── web.php             # Definición de rutas
├── vendor/                 # Composer
└── composer.json
```

---

## **Instalación**

1. Clonar o descomprimir el proyecto:

```bash
git clone <url-del-proyecto>
cd mi-framework
```

2. Instalar dependencias con Composer:

```bash
composer install
```

3. Crear archivo `.env` basado en `.env.example`:

```
APP_NAME=MiMiniFramework
APP_ENV=local
APP_DEBUG=true
APP_URL_DEV=http://localhost:8000
DB_HOST=localhost
DB_DATABASE=mi_db
DB_USERNAME=root
DB_PASSWORD=secret
PATH_IMG=/assets/img/
```

> ⚠️ No subir el `.env` real a repositorios públicos.

---

## **Levantar el servidor (desarrollo)**

Usar el servidor integrado de PHP apuntando a la carpeta `public`:

```bash
php -S localhost:8000 -t public
```

Luego abrir en navegador:

```
http://localhost:8000
```

---

## **Uso de rutas**

- Todas las rutas se definen en `routes/web.php`.
- Ejemplo de rutas:

```php
use Core\Router;
use App\Controllers\HomeController;

Router::get('/', [HomeController::class, 'index']);
Router::get('/about', [HomeController::class, 'about']);
Router::get('/user/:id', [HomeController::class, 'showUser']);
```

- El Router soporta **callbacks anónimos** y **controladores con métodos**.  
- Permite **rutas dinámicas** con parámetros (`:id`).

---

## **Controladores**

- Todos los controladores extienden `app/Controllers/Controller.php`.  
- Métodos útiles en el controlador base:

```php
$this->views('home.index', ['title' => 'Página principal']); // devuelve HTML
$this->render('home.index', ['title' => 'Página principal']); // imprime HTML directamente
```

---

## **Vistas**

- Ubicadas en `resources/views/`  
- Se pueden usar **layouts** y **partials**:

```
resources/views/
├── home/index.php
├── home/about.php
├── layouts/main.php
└── partials/header.php
```

- Se pueden llamar usando puntos:

```php
$this->views('home.index', ['title' => 'Página principal']);
```
Se convierte automáticamente en `resources/views/home/index.php`.

---

## **Variables de entorno**

- Se cargan desde `.env` mediante `vlucas/phpdotenv`.  
- También se definen **constantes globales** en `config/env/env.php`:

```php
PATH_APP, NAME_APP, IMG_URL_FILE, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

---

## **Extensiones futuras recomendadas**

- Request y Response abstraction  
- Middleware (auth, logging)  
- Motor de templates avanzado (layouts, secciones)  
- Helper de assets (`asset()`, `url()`)  
- Autenticación básica  
- Cache de vistas o configuración  
- Validaciones y Form Request

---

## **Notas**

- La estructura está pensada para **desarrollo local**.  
- Se puede extender fácilmente para soportar funcionalidades tipo Laravel.

