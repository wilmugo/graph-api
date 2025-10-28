# 🚀 Inicio Rápido - Graph API

## Instalación en 3 Pasos

### 1️⃣ Ejecutar el script de setup

```bash
chmod +x setup.sh
./setup.sh
```

### 2️⃣ Verificar que está corriendo

Abrir en el navegador: http://localhost:8000

Deberías ver:
```json
{
  "message": "Graph API",
  "version": "1.0.0",
  "documentation": "http://localhost:8000/api/documentation"
}
```

### 3️⃣ Probar la API

```bash
# Listar nodos raíz
curl http://localhost:8000/api/v1/nodes

# Crear un nodo
curl -X POST http://localhost:8000/api/v1/nodes \
  -H "Content-Type: application/json" \
  -d '{"id": 50, "parent_id": null}'
```

## 🎯 Accesos Rápidos

- **API Base**: http://localhost:8000
- **Swagger UI**: http://localhost:8000/api/documentation
- **Colección Postman**: Importar `postman_collection.json`

## 📝 Ejemplos Rápidos

### Listar nodos en español
```bash
curl -H "Accept-Language: es" http://localhost:8000/api/v1/nodes
```

### Listar con zona horaria de Nueva York
```bash
curl -H "Timezone: America/New_York" http://localhost:8000/api/v1/nodes
```

### Obtener hijos con profundidad 3
```bash
curl "http://localhost:8000/api/v1/nodes/1/children?depth=3"
```

### Eliminar un nodo
```bash
curl -X DELETE http://localhost:8000/api/v1/nodes/9
```

## ⚠️ Troubleshooting

### La API no responde
```bash
# Ver logs
docker compose logs -f app

# Reiniciar contenedores
docker compose restart
```

### Error de base de datos
```bash
# Esperar a que MySQL esté listo
sleep 10

# Reiniciar migraciones
docker compose exec app php artisan migrate:fresh --seed
```

### Error de permisos
```bash
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

## 🛑 Detener la API

```bash
docker compose down
```

## 🔄 Reiniciar desde cero

```bash
docker compose down -v
./setup.sh
```

---

Para más detalles, ver [README.md](README.md) o [DEPLOYMENT.md](DEPLOYMENT.md)
