# To-Do App

Lista de tareas hecha con Laravel, Vue , Inertia y SQLite.

## Funciones
- Crear, editar y eliminar tareas, con prioridad
- Marcar y desmarcar como completadas
- Filtros (todas, pendientes, completadas)
- Contador de pendientes y barra de progreso

## Requisitos
PHP 8.3+, Composer, Node.js 22+ y Git.

## Instalación
```bash
git clone https://github.com/joelsanran/todo-app.git
cd todo-app
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```
Si `migrate` pregunta si deseas crear la base de datos SQLite, responde que sí.
Abre http://127.0.0.1:8000

## Pruebas
```bash
php artisan test
```

## Decisiones técnicas
- **Vue con Inertia:** interfaz sin recargas, sin mantener una API aparte.
- **SQLite:** no requiere un servidor de base de datos.
- **Ruta resource:** rutas CRUD limpias (GET, POST, PUT/PATCH, DELETE).
- **Validación en el servidor:** título obligatorio y prioridades limitadas.
- **Filtros en la URL:** se conservan al recargar.
- **CSS :** diseño adaptable sin librerías de componentes.