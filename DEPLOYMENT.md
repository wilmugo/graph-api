# Graph API - Instrucciones de Despliegue

## Requisitos Previos

- Docker y Docker Compose instalados
- Git instalado
- Puertos 8000 y 3306 disponibles

## Despliegue con Docker (Recomendado)

### 1. Clonar el repositorio

```bash
git clone <repository-url>
cd graph-api
```

### 2. Construir y levantar los contenedores

```bash
docker compose up -d --build
```

Este comando:
- Construye la imagen de la aplicación
- Levanta los contenedores de la aplicación, Nginx y MySQL
- Configura la red entre los contenedores

### 3. Instalar dependencias de PHP

```bash
docker compose exec app composer install
```

### 4. Generar la clave de la aplicación

```bash
docker compose exec app php artisan key:generate
```

### 5. Ejecutar las migraciones

```bash
docker compose exec app php artisan migrate
```

### 6. Ejecutar los seeders (carga inicial de datos)

```bash
docker compose exec app php artisan db:seed
```

### 7. Generar la documentación Swagger

```bash
docker compose exec app php artisan l5-swagger:generate
```

### 8. Verificar que la aplicación está corriendo

Abrir en el navegador:
- **API**: http://localhost:8000
- **Documentación Swagger**: http://localhost:8000/api/documentation

## Comandos Útiles

### Ver logs de la aplicación

```bash
docker compose logs -f app
```

### Ver logs de Nginx

```bash
docker compose logs -f nginx
```

### Ver logs de MySQL

```bash
docker compose logs -f db
```

### Acceder al contenedor de la aplicación

```bash
docker compose exec app bash
```

### Acceder a MySQL

```bash
docker compose exec db mysql -u graph_user -p graph_api
# Password: password
```

### Detener los contenedores

```bash
docker compose down
```

### Detener y eliminar volúmenes (elimina la base de datos)

```bash
docker compose down -v
```

### Reiniciar la base de datos

```bash
docker compose exec app php artisan migrate:fresh --seed
```

## Estructura del Proyecto

```
graph-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── NodeController.php
│   │   └── Middleware/
│   │       ├── LocaleMiddleware.php
│   │       └── TimezoneMiddleware.php
│   ├── Models/
│   │   └── Node.php
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   └── Services/
│       └── NumberTranslationService.php
├── config/
│   ├── app.php
│   ├── database.php
│   └── l5-swagger.php
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000000_create_nodes_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── NodeSeeder.php
├── docker/
│   └── nginx/
│       └── default.conf
├── routes/
│   ├── api.php
│   ├── console.php
│   └── web.php
├── docker-compose.yml
├── Dockerfile
├── postman_collection.json
└── README.md
```

## Endpoints de la API

### Base URL
```
http://localhost:8000/api/v1
```

### Headers Opcionales

- **Accept-Language**: Idioma en formato ISO 639-1 (en, es, fr)
- **Timezone**: Zona horaria (ej: America/New_York, Europe/Madrid)

### Endpoints Disponibles

#### 1. Listar nodos raíz
```
GET /api/v1/nodes?depth=1
```

#### 2. Crear nodo
```
POST /api/v1/nodes
Body: {
  "id": 30,
  "parent_id": null
}
```

#### 3. Obtener nodo por ID
```
GET /api/v1/nodes/{id}
```

#### 4. Listar hijos de un nodo
```
GET /api/v1/nodes/{id}/children?depth=2
```

#### 5. Eliminar nodo
```
DELETE /api/v1/nodes/{id}
```

## Ejemplos de Uso

### Crear un nodo raíz en español

```bash
curl -X POST http://localhost:8000/api/v1/nodes \
  -H "Content-Type: application/json" \
  -H "Accept-Language: es" \
  -d '{"id": 30, "parent_id": null}'
```

### Listar nodos con zona horaria de Nueva York

```bash
curl -X GET "http://localhost:8000/api/v1/nodes?depth=2" \
  -H "Accept-Language: en" \
  -H "Timezone: America/New_York"
```

### Obtener hijos de un nodo en francés

```bash
curl -X GET "http://localhost:8000/api/v1/nodes/1/children?depth=3" \
  -H "Accept-Language: fr" \
  -H "Timezone: Europe/Paris"
```

## Colección de Postman

Importar el archivo `postman_collection.json` en Postman para probar todos los endpoints.

## Documentación Swagger

Una vez que la aplicación esté corriendo, acceder a:
```
http://localhost:8000/api/documentation
```

## Troubleshooting

### Error de permisos en storage

```bash
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Error de conexión a la base de datos

Verificar que el contenedor de MySQL esté corriendo:
```bash
docker compose ps
```

Esperar unos segundos para que MySQL termine de inicializarse.

### Regenerar documentación Swagger

```bash
docker compose exec app php artisan l5-swagger:generate
```

## Variables de Entorno

Las variables de entorno se configuran en el archivo `.env`:

```env
APP_NAME="Graph API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=graph_api
DB_USERNAME=graph_user
DB_PASSWORD=password
```

## Tecnologías Utilizadas

- **Laravel 12**: Framework PHP
- **MySQL 8.0**: Base de datos
- **Docker & Docker Compose**: Containerización
- **Nginx**: Servidor web
- **Swagger/OpenAPI**: Documentación de la API
- **PHP 8.3**: Lenguaje de programación

## Características Implementadas

✅ CRUD completo de nodos  
✅ Estructura de árbol con múltiples raíces  
✅ Traducción de títulos (EN, ES, FR)  
✅ Conversión de zona horaria  
✅ Profundidad configurable en listados  
✅ Validación de eliminación (no permite eliminar nodos con hijos)  
✅ Documentación Swagger completa  
✅ Seeder con datos de prueba  
✅ Docker para fácil despliegue  
✅ Colección de Postman  
✅ Manejo de errores apropiado  

## Soporte

Para cualquier problema o pregunta, contactar a: reclutamiento+test@grupoapok.com
