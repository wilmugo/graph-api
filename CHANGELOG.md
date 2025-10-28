# 📝 Changelog - Graph API

## [1.0.2] - 2024-01-15

### 🔧 Corregido

- **docker-compose.yml**: Eliminado atributo `version` obsoleto en Docker Compose v2
  - Elimina advertencia: "the attribute `version` is obsolete"
  
- **Dockerfile**: Corregidos múltiples problemas
  - ✅ Removido `composer install` del build (ahora se ejecuta vía `setup.sh`)
  - ✅ Agregada creación de directorios necesarios de Laravel
  - ✅ Creación de `storage/framework/cache/data`
  - ✅ Creación de `storage/framework/sessions`
  - ✅ Creación de `storage/framework/views`
  - ✅ Creación de `storage/logs`
  - ✅ Creación de `bootstrap/cache`
  - ✅ Permisos correctos aplicados después de crear directorios

### 📝 Mejorado

- Proceso de construcción más rápido y confiable
- Mejor separación de responsabilidades (build vs setup)
- Los contenedores ahora se construyen sin errores
- Estructura de directorios de Laravel completa desde el inicio

---

## [1.0.1] - 2024-01-15

### 🔄 Actualizado

- **Docker Compose v2**: Migración completa de `docker-compose` a `docker compose`
  - ✅ Actualizado `setup.sh` con sintaxis v2
  - ✅ Actualizado `README.md`
  - ✅ Actualizado `DEPLOYMENT.md`
  - ✅ Actualizado `QUICKSTART.md`
  - ✅ Actualizado `ENTREGA.md`
  - ✅ Actualizado `PROJECT_SUMMARY.md`
  - ✅ Actualizado `IMPLEMENTATION_SUMMARY.md`
  - ✅ Actualizado `CHECKLIST.md`
  - ✅ Actualizado `INDEX.md`
  - ✅ Actualizado `GIT_GUIDE.md`

### ➕ Agregado

- **DOCKER_COMPOSE_V2.md**: Guía completa sobre Docker Compose v2
  - Explicación de diferencias entre v1 y v2
  - Comandos actualizados
  - Guía de migración
  - Ventajas de v2
  - Instrucciones de instalación

### 📚 Documentación

- Agregada nota en README sobre requisito de Docker Compose v2
- Actualizada verificación en setup.sh para detectar Docker Compose v2
- Mejorados mensajes de error en setup.sh

---

## [1.0.0] - 2024-01-15

### 🎉 Lanzamiento Inicial

#### ✨ Características

- **API REST completa** para gestión de árbol de nodos
- **CRUD completo**: Crear, Listar, Obtener, Eliminar nodos
- **Múltiples raíces**: Soporte para varios nodos raíz
- **Traducción multiidioma**: EN, ES, FR
- **Conversión de zona horaria**: Header `Timezone`
- **Profundidad configurable**: Parámetro `depth` en queries
- **Validaciones robustas**: No permite eliminar nodos con hijos

#### 🐳 Docker

- Dockerfile optimizado con PHP 8.3-FPM
- docker-compose.yml con 3 servicios (app, nginx, mysql)
- Configuración de Nginx
- Script de setup automatizado
- Volúmenes persistentes
- Red personalizada

#### 📚 Documentación

- README.md - Visión general
- QUICKSTART.md - Instalación en 3 pasos
- DEPLOYMENT.md - Guía detallada
- API_EXAMPLES.md - Ejemplos completos
- IMPLEMENTATION_SUMMARY.md - Detalles técnicos
- PROJECT_SUMMARY.md - Resumen ejecutivo
- CHECKLIST.md - Verificación completa
- GIT_GUIDE.md - Workflow de Git
- ENTREGA.md - Documentación de entrega
- INDEX.md - Índice de navegación

#### 🧪 Testing

- Colección de Postman con 10+ requests
- Ejemplos en múltiples idiomas
- Variables configuradas

#### 🎨 Laravel

- Laravel 12 con PHP 8.3
- NodeController con 5 endpoints
- Node Model con relaciones de árbol
- NumberTranslationService (EN, ES, FR)
- LocaleMiddleware para traducción
- TimezoneMiddleware para conversión
- Migración de base de datos
- Seeder con 27 nodos de prueba

#### 📊 Swagger

- Documentación OpenAPI 3.0
- UI interactivo
- Schemas definidos
- Ejemplos incluidos

---

## Formato del Changelog

Este changelog sigue el formato de [Keep a Changelog](https://keepachangelog.com/es-ES/1.0.0/),
y este proyecto adhiere a [Semantic Versioning](https://semver.org/lang/es/).

### Tipos de Cambios

- **Agregado** (`Added`): Para nuevas características
- **Cambiado** (`Changed`): Para cambios en funcionalidad existente
- **Deprecado** (`Deprecated`): Para características que serán removidas
- **Removido** (`Removed`): Para características removidas
- **Corregido** (`Fixed`): Para corrección de bugs
- **Seguridad** (`Security`): Para vulnerabilidades

---

## Versionado

- **MAJOR** (X.0.0): Cambios incompatibles en la API
- **MINOR** (0.X.0): Nuevas características compatibles
- **PATCH** (0.0.X): Correcciones de bugs compatibles

---

**Última actualización**: 2024-01-15  
**Versión actual**: 1.0.1
