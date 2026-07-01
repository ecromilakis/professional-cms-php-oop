# Professional CMS

Professional CMS es la primera version funcional de un sistema de gestion de contenido orientado a objetos. Esta pensado como base profesional para un portafolio de desarrollador y como punto de partida para evolucionar hacia MVC propio, Composer, PSR-4, SOLID, Laravel, APIs REST, React, Docker, pruebas automatizadas y despliegue continuo.

## Tecnologias

- PHP 8.3
- MySQL 8
- PDO
- HTML5, CSS3 y JavaScript ES6
- Bootstrap 5

## Funcionalidades

- Autenticacion con sesiones, `password_hash()` y `password_verify()`.
- Proteccion de rutas privadas y tokens CSRF en formularios.
- Dashboard responsive con totales de articulos, comentarios, categorias y usuarios.
- CRUD completo de articulos con slug, contenido, imagen destacada, categoria y estado.
- CRUD completo de categorias.
- CRUD completo de comentarios relacionados con articulos.
- CRUD completo de usuarios relacionados con roles.
- Acceso a datos mediante clases y PDO Prepared Statements.
- Escape de salida HTML para reducir riesgo de XSS.

## Estructura

```text
config/                 Configuracion general y conexion PDO
controllers/            Controladores por modulo
models/                 Entidades y acceso a datos
views/                  Vistas del panel
includes/               Layout y funciones compartidas
public/                 Punto de entrada publico
public/assets/css/      Estilos de la aplicacion
public/assets/js/       JavaScript propio
public/uploads/         Imagenes cargadas desde articulos
database/migrations/    Script SQL inicial
docs/                   Documentacion complementaria
```

## Instalacion

1. Crea la base de datos y tablas ejecutando `database/migrations/001_initial_schema.sql` en MySQL 8.
2. Ajusta las credenciales en `config/app.php`.
3. Configura el servidor web para apuntar a la carpeta `public`.
4. Entra a `public/index.php`.

Credenciales iniciales:

- Email: `admin@example.com`
- Contrasena: `password123`

Cambia estas credenciales despues del primer acceso.

## Capturas

- `docs/screenshots/dashboard.png` pendiente.
- `docs/screenshots/articles.png` pendiente.
- `docs/screenshots/users.png` pendiente.

## Roadmap

- Sprint 2: Router y controlador base para formalizar MVC propio.
- Sprint 3: Composer, autoload PSR-4 y namespaces.
- Sprint 4: Servicios, repositorios y principios SOLID.
- Sprint 5: Pruebas automatizadas y GitHub Actions.
- Sprint 6: Migracion progresiva a Laravel y Laravel API REST.
- Sprint 7: Frontend React consumiendo API.
- Sprint 8: Dockerizacion del entorno.
- Futuro: Comparativa y version equivalente con Django y FastAPI.
