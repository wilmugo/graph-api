#!/bin/bash

echo "========================================="
echo "  Graph API - Setup Script"
echo "========================================="
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker no está instalado. Por favor instalar Docker primero."
    exit 1
fi

# Check if Docker Compose is available (v2 syntax)
if ! docker compose version &> /dev/null; then
    echo "❌ Docker Compose no está disponible. Por favor instalar Docker Compose primero."
    exit 1
fi

echo "✅ Docker y Docker Compose están instalados"
echo ""

# Build and start containers
echo "🔨 Construyendo y levantando contenedores..."
docker compose up -d --build

if [ $? -ne 0 ]; then
    echo "❌ Error al construir los contenedores"
    exit 1
fi

echo "✅ Contenedores levantados"
echo ""

# Wait for MySQL to be ready
echo "⏳ Esperando a que MySQL esté listo..."
sleep 10

# Install dependencies
echo "📦 Instalando dependencias de PHP..."
docker compose exec -T app composer install --no-interaction

if [ $? -ne 0 ]; then
    echo "❌ Error al instalar dependencias"
    exit 1
fi

echo "✅ Dependencias instaladas"
echo ""

# Generate application key
echo "🔑 Generando clave de aplicación..."
docker compose exec -T app php artisan key:generate --force

if [ $? -ne 0 ]; then
    echo "❌ Error al generar la clave"
    exit 1
fi

echo "✅ Clave generada"
echo ""

# Run migrations
echo "🗄️  Ejecutando migraciones..."
docker compose exec -T app php artisan migrate --force

if [ $? -ne 0 ]; then
    echo "❌ Error al ejecutar migraciones"
    exit 1
fi

echo "✅ Migraciones ejecutadas"
echo ""

# Run seeders
echo "🌱 Ejecutando seeders..."
docker compose exec -T app php artisan db:seed --force

if [ $? -ne 0 ]; then
    echo "❌ Error al ejecutar seeders"
    exit 1
fi

echo "✅ Seeders ejecutados"
echo ""

# Generate Swagger documentation
echo "📚 Generando documentación Swagger..."
docker compose exec -T app php artisan l5-swagger:generate

if [ $? -ne 0 ]; then
    echo "⚠️  Advertencia: No se pudo generar la documentación Swagger"
fi

echo "✅ Documentación generada"
echo ""

# Set permissions
echo "🔒 Configurando permisos..."
docker compose exec -T app chmod -R 775 storage bootstrap/cache
docker compose exec -T app chown -R www-data:www-data storage bootstrap/cache

echo "✅ Permisos configurados"
echo ""

echo "========================================="
echo "  ✅ Setup completado exitosamente!"
echo "========================================="
echo ""
echo "🌐 La API está disponible en: http://localhost:8000"
echo "📖 Documentación Swagger: http://localhost:8000/api/documentation"
echo ""
echo "Comandos útiles:"
echo "  - Ver logs: docker compose logs -f app"
echo "  - Detener: docker compose down"
echo "  - Reiniciar DB: docker compose exec app php artisan migrate:fresh --seed"
echo ""
