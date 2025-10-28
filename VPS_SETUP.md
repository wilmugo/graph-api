# 🌐 Configuración para VPS

## 📝 Problema Resuelto

El error que viste era porque las dependencias de Composer no estaban instaladas. Esto ya se ha corregido ejecutando:

```bash
✅ composer install
✅ php artisan key:generate
✅ php artisan migrate
✅ php artisan db:seed
✅ php artisan l5-swagger:generate
```

## 🔧 Configuración para VPS

Para que la API funcione correctamente en tu VPS, necesitas actualizar algunas configuraciones:

### 1. Actualizar el archivo `.env`

Edita el archivo `.env` y cambia las siguientes variables:

```bash
# Reemplaza localhost con la IP de tu VPS
APP_URL=http://TU_IP_VPS:8000

# Para Swagger
L5_SWAGGER_CONST_HOST=http://TU_IP_VPS:8000
```

**Ejemplo:**
Si tu VPS tiene la IP `192.168.1.100`, entonces:

```bash
APP_URL=http://192.168.1.100:8000
L5_SWAGGER_CONST_HOST=http://192.168.1.100:8000
```

### 2. Regenerar la documentación Swagger

Después de cambiar el `.env`, regenera Swagger:

```bash
docker compose exec app php artisan l5-swagger:generate
```

### 3. Limpiar la caché de configuración

```bash
docker compose exec app php artisan config:clear
docker compose exec app php artisan config:cache
```

### 4. Verificar que funciona

Abre en tu navegador:

```
http://TU_IP_VPS:8000/api/documentation
```

## 🔒 Configuración de Firewall

Asegúrate de que el puerto 8000 esté abierto en tu VPS:

### Ubuntu/Debian con UFW
```bash
sudo ufw allow 8000/tcp
sudo ufw reload
```

### CentOS/RHEL con firewalld
```bash
sudo firewall-cmd --permanent --add-port=8000/tcp
sudo firewall-cmd --reload
```

### AWS/GCP/Azure
Configura las reglas de seguridad (Security Groups) para permitir tráfico entrante en el puerto 8000.

## 🌍 Acceso desde Internet

Si quieres acceder desde internet (no solo desde la red local):

1. **Configura tu router** para hacer port forwarding del puerto 8000 a tu VPS
2. **Usa tu IP pública** en lugar de la IP local
3. **Considera usar un dominio** con servicios como:
   - No-IP (gratuito)
   - DuckDNS (gratuito)
   - Cloudflare (gratuito)

## 🔐 Seguridad para Producción

Si vas a usar esto en producción, considera:

### 1. Usar HTTPS con Nginx y Let's Encrypt

Crea un archivo `docker-compose.prod.yml`:

```yaml
services:
  nginx:
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./docker/nginx/ssl.conf:/etc/nginx/conf.d/default.conf
      - ./certbot/conf:/etc/letsencrypt
      - ./certbot/www:/var/www/certbot
```

### 2. Cambiar credenciales de MySQL

En `.env`:
```bash
DB_PASSWORD=tu_password_seguro_aqui
MYSQL_ROOT_PASSWORD=otro_password_seguro
```

### 3. Deshabilitar debug

En `.env`:
```bash
APP_ENV=production
APP_DEBUG=false
```

### 4. Configurar CORS si es necesario

Si tu frontend está en otro dominio, instala Laravel CORS:

```bash
docker compose exec app composer require fruitcake/laravel-cors
```

## 📊 Verificación Completa

### 1. Verificar que los contenedores están corriendo
```bash
docker compose ps
```

Deberías ver:
```
✅ graph-api-app    - Up
✅ graph-api-nginx  - Up
✅ graph-api-db     - Up
```

### 2. Verificar logs
```bash
# Ver logs de la aplicación
docker compose logs -f app

# Ver logs de Nginx
docker compose logs -f nginx

# Ver logs de MySQL
docker compose logs -f db
```

### 3. Probar los endpoints

```bash
# Desde el VPS
curl http://localhost:8000/api/v1/nodes

# Desde tu máquina local (reemplaza con tu IP)
curl http://TU_IP_VPS:8000/api/v1/nodes
```

## 🎯 URLs Finales

Una vez configurado, podrás acceder a:

- **API Base**: `http://TU_IP_VPS:8000`
- **Swagger UI**: `http://TU_IP_VPS:8000/api/documentation`
- **Endpoints**: `http://TU_IP_VPS:8000/api/v1/nodes`

## 🔄 Reiniciar Servicios

Si haces cambios en la configuración:

```bash
# Reiniciar todos los servicios
docker compose restart

# O reconstruir si cambiaste el Dockerfile
docker compose up -d --build
```

## 📝 Notas Importantes

1. ✅ **Las dependencias ya están instaladas** - No necesitas ejecutar `composer install` de nuevo
2. ✅ **La base de datos ya está migrada** - Tienes 27 nodos de prueba
3. ✅ **Swagger ya está generado** - Solo necesitas actualizar la URL
4. ⚠️ **Cambia las credenciales** si vas a usar en producción
5. ⚠️ **Configura HTTPS** para producción

## 🆘 Troubleshooting

### Error: "Connection refused"
- Verifica que el firewall permita el puerto 8000
- Verifica que Docker esté corriendo: `docker compose ps`

### Error: "502 Bad Gateway"
- Verifica los logs: `docker compose logs -f nginx`
- Reinicia los contenedores: `docker compose restart`

### Swagger no carga
- Verifica que `APP_URL` y `L5_SWAGGER_CONST_HOST` estén correctos en `.env`
- Regenera Swagger: `docker compose exec app php artisan l5-swagger:generate`
- Limpia caché: `docker compose exec app php artisan config:clear`

---

**Estado actual**: ✅ API completamente funcional y lista para usar
