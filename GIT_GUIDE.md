# 📝 Guía de Git - Graph API

## 🚀 Inicialización del Repositorio

El repositorio ya está inicializado. Para verificar:

```bash
git status
```

## 📦 Preparar el Primer Commit

### 1. Agregar todos los archivos

```bash
git add .
```

### 2. Crear el commit inicial

```bash
git commit -m "Initial commit: Laravel 12 Graph API with Docker

- Complete REST API for tree node management
- Multi-language support (EN, ES, FR)
- Timezone conversion
- Configurable depth for children listing
- Docker setup with MySQL, Nginx, PHP-FPM
- Swagger/OpenAPI documentation
- Postman collection included
- Comprehensive documentation
- One-command setup script"
```

## 🌐 Conectar con Repositorio Remoto

### Opción 1: GitHub

```bash
# Crear repositorio en GitHub primero, luego:
git remote add origin https://github.com/tu-usuario/graph-api.git
git branch -M main
git push -u origin main
```

### Opción 2: GitLab

```bash
# Crear repositorio en GitLab primero, luego:
git remote add origin https://gitlab.com/tu-usuario/graph-api.git
git branch -M main
git push -u origin main
```

### Opción 3: Bitbucket

```bash
# Crear repositorio en Bitbucket primero, luego:
git remote add origin https://bitbucket.org/tu-usuario/graph-api.git
git branch -M main
git push -u origin main
```

## 📋 Estructura de Commits Recomendada

Si prefieres commits más granulares, puedes reorganizar:

```bash
# Reset al estado inicial
git reset --soft HEAD~1

# Commits por feature
git add Dockerfile docker-compose.yml docker/
git commit -m "feat: Add Docker configuration"

git add composer.json config/ bootstrap/ artisan
git commit -m "feat: Add Laravel 12 base structure"

git add database/migrations/ database/seeders/
git commit -m "feat: Add database schema and seeders"

git add app/Models/
git commit -m "feat: Add Node model with tree relationships"

git add app/Http/Middleware/
git commit -m "feat: Add locale and timezone middleware"

git add app/Services/
git commit -m "feat: Add number translation service"

git add app/Http/Controllers/
git commit -m "feat: Add Node API controller with Swagger docs"

git add routes/
git commit -m "feat: Add API routes"

git add postman_collection.json
git commit -m "docs: Add Postman collection"

git add *.md setup.sh
git commit -m "docs: Add comprehensive documentation and setup script"
```

## 🏷️ Tags para Versiones

```bash
# Crear tag para v1.0.0
git tag -a v1.0.0 -m "Version 1.0.0 - Initial release

Features:
- Complete CRUD for tree nodes
- Multi-language support (EN, ES, FR)
- Timezone conversion
- Configurable depth
- Docker deployment
- Swagger documentation
- Postman collection"

# Push tags
git push origin --tags
```

## 🌿 Estrategia de Branches

### Para Desarrollo Futuro

```bash
# Branch para desarrollo
git checkout -b develop

# Branch para features
git checkout -b feature/authentication
git checkout -b feature/pagination
git checkout -b feature/caching

# Branch para fixes
git checkout -b fix/timezone-validation
git checkout -b fix/translation-missing

# Branch para releases
git checkout -b release/v1.1.0
```

## 📝 Convenciones de Commits

Usar [Conventional Commits](https://www.conventionalcommits.org/):

```bash
# Features
git commit -m "feat: add pagination to nodes listing"
git commit -m "feat(api): add authentication with JWT"

# Fixes
git commit -m "fix: correct timezone conversion for DST"
git commit -m "fix(seeder): update node relationships"

# Documentation
git commit -m "docs: update API examples"
git commit -m "docs(readme): add troubleshooting section"

# Refactoring
git commit -m "refactor: extract translation logic to service"
git commit -m "refactor(controller): simplify node formatting"

# Tests
git commit -m "test: add unit tests for Node model"
git commit -m "test(api): add integration tests for endpoints"

# Chores
git commit -m "chore: update dependencies"
git commit -m "chore(docker): optimize Dockerfile"
```

## 🔍 Verificar Estado

```bash
# Ver estado actual
git status

# Ver historial
git log --oneline --graph --all

# Ver diferencias
git diff

# Ver archivos ignorados
git status --ignored
```

## 🚫 Archivos Ignorados

El `.gitignore` ya está configurado para ignorar:

```
/vendor/          # Dependencias de Composer
/node_modules/    # Dependencias de Node
.env              # Variables de entorno
storage/logs/*    # Logs
storage/framework/cache/*  # Cache
```

## 📤 Preparar para Entrega

### 1. Verificar que todo está commiteado

```bash
git status
# Debe mostrar: "nothing to commit, working tree clean"
```

### 2. Crear archivo ZIP (opcional)

```bash
git archive --format=zip --output=graph-api-v1.0.0.zip HEAD
```

### 3. Generar changelog

```bash
git log --pretty=format:"- %s" > CHANGELOG.md
```

## 🔐 Configuración de Git

### Configurar usuario (si no está configurado)

```bash
git config user.name "Tu Nombre"
git config user.email "tu.email@example.com"
```

### Configuración global recomendada

```bash
# Editor por defecto
git config --global core.editor "vim"

# Colores en terminal
git config --global color.ui auto

# Alias útiles
git config --global alias.st status
git config --global alias.co checkout
git config --global alias.br branch
git config --global alias.ci commit
git config --global alias.unstage 'reset HEAD --'
git config --global alias.last 'log -1 HEAD'
git config --global alias.lg "log --graph --pretty=format:'%Cred%h%Creset -%C(yellow)%d%Creset %s %Cgreen(%cr) %C(bold blue)<%an>%Creset' --abbrev-commit"
```

## 📊 Estadísticas del Proyecto

```bash
# Líneas de código por tipo
git ls-files | grep '\.php$' | xargs wc -l

# Número de commits
git rev-list --count HEAD

# Contribuidores
git shortlog -sn

# Archivos más modificados
git log --pretty=format: --name-only | sort | uniq -c | sort -rg | head -10
```

## 🔄 Sincronización

```bash
# Obtener cambios del remoto
git fetch origin

# Actualizar branch actual
git pull origin main

# Subir cambios
git push origin main
```

## 🆘 Comandos Útiles

```bash
# Deshacer último commit (mantener cambios)
git reset --soft HEAD~1

# Deshacer último commit (descartar cambios)
git reset --hard HEAD~1

# Ver cambios de un commit específico
git show <commit-hash>

# Buscar en el historial
git log --all --grep="translation"

# Ver quién modificó cada línea
git blame app/Models/Node.php

# Crear branch desde commit específico
git checkout -b hotfix/issue-123 <commit-hash>
```

## 📋 Checklist Pre-Push

Antes de hacer push, verificar:

- [ ] Código funciona localmente
- [ ] Tests pasan (si existen)
- [ ] Documentación actualizada
- [ ] `.env` no está en el repositorio
- [ ] Archivos sensibles ignorados
- [ ] Commits tienen mensajes descriptivos
- [ ] No hay archivos temporales
- [ ] README actualizado

## 🎯 Comandos para Entrega

```bash
# 1. Verificar estado limpio
git status

# 2. Crear tag de release
git tag -a v1.0.0 -m "Release v1.0.0"

# 3. Push con tags
git push origin main --tags

# 4. Crear release en GitHub/GitLab
# (Usar la interfaz web)

# 5. Generar archivo de entrega
git archive --format=zip --output=graph-api-v1.0.0.zip v1.0.0
```

## 📧 Información para el README del Repositorio

Agregar al README del repositorio remoto:

```markdown
## 🔗 Enlaces Útiles

- **Demo**: http://your-demo-url.com (si aplica)
- **Documentación**: Ver [DEPLOYMENT.md](DEPLOYMENT.md)
- **API Docs**: http://localhost:8000/api/documentation
- **Postman**: Importar [postman_collection.json](postman_collection.json)

## 🤝 Contribuir

Este proyecto fue desarrollado como prueba técnica para Grupo Apok.

## 📄 Licencia

MIT License
```

## ✅ Verificación Final

```bash
# Verificar que todo está bien
git log --oneline
git remote -v
git branch -a
git tag -l
```

---

**Nota**: Este proyecto está listo para ser compartido en un repositorio público o privado según los requerimientos de la entrega.
