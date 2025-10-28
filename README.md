# Graph API - Tree Node Management

API REST para navegación y operaciones en un árbol de nodos, desarrollada con Laravel 12 y Docker.

## 🚀 Inicio Rápido

### Opción 1: Script Automático (Recomendado)

```bash
chmod +x setup.sh
./setup.sh
```

### Opción 2: Paso a Paso

```bash
# 1. Levantar contenedores
docker compose up -d --build

# 2. Instalar dependencias
docker compose exec app composer install

# 3. Generar clave de aplicación
docker compose exec app php artisan key:generate

# 4. Ejecutar migraciones
docker compose exec app php artisan migrate

# 5. Cargar datos de prueba
docker compose exec app php artisan db:seed

# 6. Generar documentación Swagger
docker compose exec app php artisan l5-swagger:generate
```

## 📋 Requisitos

- Docker y Docker Compose v2
- Puertos 8000 y 3306 disponibles

> **Nota**: Este proyecto usa Docker Compose v2 (`docker compose` con espacio). Ver [DOCKER_COMPOSE_V2.md](DOCKER_COMPOSE_V2.md) para más información.

## 🌐 Acceso

- **API**: http://localhost:8000
- **Documentación Swagger**: http://localhost:8000/api/documentation

## 📚 Endpoints

### Base URL: `http://localhost:8000/api/v1`

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/nodes` | Listar nodos raíz |
| POST | `/nodes` | Crear nodo |
| GET | `/nodes/{id}` | Obtener nodo por ID |
| GET | `/nodes/{id}/children` | Listar hijos de un nodo |
| DELETE | `/nodes/{id}` | Eliminar nodo |

### Headers Opcionales

- **Accept-Language**: `en`, `es`, `fr` (traduce el campo `title`)
- **Timezone**: Zona horaria para `created_at` (ej: `America/New_York`)

### Parámetros de Query

- **depth**: Profundidad de hijos a incluir (por defecto: 1)

## 📖 Ejemplos de Uso

### Crear un nodo raíz

```bash
curl -X POST http://localhost:8000/api/v1/nodes \
  -H "Content-Type: application/json" \
  -H "Accept-Language: es" \
  -d '{"id": 30, "parent_id": null}'
```

### Listar nodos con profundidad 2 en español

```bash
curl -X GET "http://localhost:8000/api/v1/nodes?depth=2" \
  -H "Accept-Language: es" \
  -H "Timezone: America/Mexico_City"
```

### Obtener hijos de un nodo

```bash
curl -X GET "http://localhost:8000/api/v1/nodes/1/children?depth=3" \
  -H "Accept-Language: fr" \
  -H "Timezone: Europe/Paris"
```

## 🗂️ Estructura del Proyecto

```
graph-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   └── NodeController.php      # Controlador principal
│   │   └── Middleware/
│   │       ├── LocaleMiddleware.php    # Manejo de idioma
│   │       └── TimezoneMiddleware.php  # Manejo de zona horaria
│   ├── Models/
│   │   └── Node.php                    # Modelo de nodo
│   └── Services/
│       └── NumberTranslationService.php # Traducción de números
├── database/
│   ├── migrations/                     # Migraciones de BD
│   └── seeders/                        # Datos de prueba
├── docker/
│   └── nginx/                          # Configuración Nginx
├── routes/
│   └── api.php                         # Rutas de la API
├── docker-compose.yml                  # Configuración Docker
├── Dockerfile                          # Imagen de la aplicación
├── postman_collection.json             # Colección de Postman
└── DEPLOYMENT.md                       # Instrucciones detalladas
```

## ✅ Características Implementadas

- ✅ CRUD completo de nodos
- ✅ Estructura de árbol con múltiples raíces
- ✅ Traducción de títulos (EN, ES, FR)
- ✅ Conversión de zona horaria
- ✅ Profundidad configurable en listados
- ✅ Validación de eliminación (no permite eliminar nodos con hijos)
- ✅ Documentación Swagger completa
- ✅ Seeder con datos de prueba
- ✅ Docker para fácil despliegue
- ✅ Colección de Postman
- ✅ Manejo de errores apropiado

## 🛠️ Tecnologías

- **Laravel 12**: Framework PHP
- **MySQL 8.0**: Base de datos
- **Docker & Docker Compose**: Containerización
- **Nginx**: Servidor web
- **Swagger/OpenAPI**: Documentación
- **PHP 8.3**: Lenguaje de programación

## 📦 Colección de Postman

Importar el archivo `postman_collection.json` en Postman para probar todos los endpoints.

## 📄 Documentación Completa

Ver [DEPLOYMENT.md](DEPLOYMENT.md) para instrucciones detalladas de despliegue y troubleshooting.

## 🔧 Comandos Útiles

```bash
# Ver logs
docker compose logs -f app

# Reiniciar base de datos
docker compose exec app php artisan migrate:fresh --seed

# Detener contenedores
docker compose down

# Acceder al contenedor
docker compose exec app bash
```

## 📧 Contacto

Para cualquier pregunta: reclutamiento+test@grupoapok.com

---

**Nota**: Los requerimientos originales de la prueba se encuentran en [README_ORIGINAL.md](README_ORIGINAL.md)
