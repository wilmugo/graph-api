# 🐳 Nota sobre Docker Compose v2

## ⚠️ Cambio Importante

Este proyecto utiliza la **sintaxis de Docker Compose v2**, que es la versión actual y recomendada por Docker.

## 📝 Diferencias Principales

### Comando Antiguo (v1) ❌
```bash
docker-compose up
docker-compose down
docker-compose exec app bash
```

### Comando Nuevo (v2) ✅
```bash
docker compose up
docker compose down
docker compose exec app bash
```

## 🔄 Cambio Principal

La diferencia es simple: **se reemplaza el guión `-` por un espacio**.

- **Antiguo**: `docker-compose` (con guión)
- **Nuevo**: `docker compose` (con espacio)

## 📚 Documentación Oficial

Para más información, consultar:
- [Docker Compose v2 Migration Guide](https://docs.docker.com/compose/migrate/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)

## ✅ Ventajas de v2

1. **Integración con Docker CLI**: Compose v2 está integrado en la plataforma Docker CLI
2. **Flags compartidos**: Puedes usar todos los flags del comando `docker` principal
3. **Mejor rendimiento**: Compose v2 es más rápido que v1
4. **Nombres de contenedor consistentes**: Usa guiones en lugar de guiones bajos
5. **Mantenimiento activo**: v1 está deprecado desde 2023

## 🔧 Verificar tu Versión

Para verificar si tienes Docker Compose v2:

```bash
docker compose version
```

Debería mostrar algo como:
```
Docker Compose version v2.x.x
```

## 📦 Instalación

Si no tienes Docker Compose v2, puedes instalarlo siguiendo las instrucciones oficiales:

### Linux
```bash
# Docker Compose v2 viene incluido con Docker Desktop
# Para instalación manual:
sudo apt-get update
sudo apt-get install docker-compose-plugin
```

### macOS
```bash
# Docker Compose v2 viene incluido con Docker Desktop
# Si usas Homebrew:
brew install docker-compose
```

### Windows
Docker Compose v2 viene incluido con Docker Desktop para Windows.

## 🔄 Migración desde v1

Si tienes scripts o documentación que usa `docker-compose`, simplemente reemplaza:

```bash
# Buscar y reemplazar en todos los archivos
find . -type f -name "*.sh" -o -name "*.md" | xargs sed -i 's/docker-compose/docker compose/g'
```

## 📋 Comandos Actualizados en este Proyecto

Todos los archivos de este proyecto han sido actualizados para usar Docker Compose v2:

- ✅ `setup.sh`
- ✅ `README.md`
- ✅ `DEPLOYMENT.md`
- ✅ `QUICKSTART.md`
- ✅ `ENTREGA.md`
- ✅ `PROJECT_SUMMARY.md`
- ✅ `IMPLEMENTATION_SUMMARY.md`
- ✅ `CHECKLIST.md`
- ✅ `INDEX.md`
- ✅ `GIT_GUIDE.md`

## 🎯 Comandos Comunes

### Iniciar servicios
```bash
docker compose up -d
```

### Detener servicios
```bash
docker compose down
```

### Ver logs
```bash
docker compose logs -f
```

### Ejecutar comandos
```bash
docker compose exec app bash
docker compose exec app php artisan migrate
```

### Reconstruir
```bash
docker compose up -d --build
```

### Ver estado
```bash
docker compose ps
```

## ⚡ Compatibilidad

Si por alguna razón necesitas mantener compatibilidad con v1, puedes:

1. Usar el flag `--compatibility`:
```bash
docker compose --compatibility up
```

2. O crear un alias:
```bash
alias docker-compose='docker compose'
```

## 📞 Soporte

Si tienes problemas con Docker Compose v2, consulta:
- [Troubleshooting Guide](https://docs.docker.com/compose/troubleshoot/)
- [GitHub Issues](https://github.com/docker/compose/issues)

---

**Nota**: Docker Compose v1 (`docker-compose`) fue deprecado en julio de 2023. Se recomienda usar Docker Compose v2 (`docker compose`) para todos los proyectos nuevos.
