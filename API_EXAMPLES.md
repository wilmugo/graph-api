# Ejemplos de Respuestas de la API

## 📋 Tabla de Contenidos

1. [Listar Nodos Raíz](#listar-nodos-raíz)
2. [Crear Nodo](#crear-nodo)
3. [Obtener Nodo por ID](#obtener-nodo-por-id)
4. [Listar Hijos](#listar-hijos)
5. [Eliminar Nodo](#eliminar-nodo)
6. [Ejemplos con Traducción](#ejemplos-con-traducción)
7. [Ejemplos con Timezone](#ejemplos-con-timezone)

---

## Listar Nodos Raíz

### Request
```bash
GET /api/v1/nodes?depth=1
Accept-Language: en
Timezone: UTC
```

### Response (200 OK)
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "parent": null,
      "title": "one",
      "created_at": "2024-01-01 00:00:00",
      "children": [
        {
          "id": 2,
          "parent": 1,
          "title": "two",
          "created_at": "2024-01-01 00:00:00"
        },
        {
          "id": 3,
          "parent": 1,
          "title": "three",
          "created_at": "2024-01-01 00:00:00"
        },
        {
          "id": 4,
          "parent": 1,
          "title": "four",
          "created_at": "2024-01-01 00:00:00"
        }
      ]
    },
    {
      "id": 10,
      "parent": null,
      "title": "ten",
      "created_at": "2024-01-01 00:00:00",
      "children": [
        {
          "id": 11,
          "parent": 10,
          "title": "eleven",
          "created_at": "2024-01-01 00:00:00"
        },
        {
          "id": 12,
          "parent": 10,
          "title": "twelve",
          "created_at": "2024-01-01 00:00:00"
        },
        {
          "id": 13,
          "parent": 10,
          "title": "thirteen",
          "created_at": "2024-01-01 00:00:00"
        }
      ]
    },
    {
      "id": 20,
      "parent": null,
      "title": "twenty",
      "created_at": "2024-01-01 00:00:00",
      "children": [
        {
          "id": 21,
          "parent": 20,
          "title": "twenty-one",
          "created_at": "2024-01-01 00:00:00"
        },
        {
          "id": 22,
          "parent": 20,
          "title": "twenty-two",
          "created_at": "2024-01-01 00:00:00"
        }
      ]
    }
  ]
}
```

---

## Crear Nodo

### Request - Nodo Raíz
```bash
POST /api/v1/nodes
Content-Type: application/json
Accept-Language: en

{
  "id": 30,
  "parent_id": null
}
```

### Response (201 Created)
```json
{
  "success": true,
  "message": "Node created successfully",
  "data": {
    "id": 30,
    "parent": null,
    "title": "thirty",
    "created_at": "2024-01-15 10:30:00"
  }
}
```

### Request - Nodo Hijo
```bash
POST /api/v1/nodes
Content-Type: application/json
Accept-Language: en

{
  "id": 31,
  "parent_id": 30
}
```

### Response (201 Created)
```json
{
  "success": true,
  "message": "Node created successfully",
  "data": {
    "id": 31,
    "parent": 30,
    "title": "thirty-one",
    "created_at": "2024-01-15 10:31:00"
  }
}
```

### Error - ID Duplicado
```bash
POST /api/v1/nodes
{
  "id": 1,
  "parent_id": null
}
```

### Response (400 Bad Request)
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "id": [
      "The id has already been taken."
    ]
  }
}
```

### Error - Parent No Existe
```bash
POST /api/v1/nodes
{
  "id": 99,
  "parent_id": 999
}
```

### Response (404 Not Found)
```json
{
  "success": false,
  "message": "Parent node not found"
}
```

---

## Obtener Nodo por ID

### Request
```bash
GET /api/v1/nodes/5
Accept-Language: en
Timezone: UTC
```

### Response (200 OK)
```json
{
  "success": true,
  "data": {
    "id": 5,
    "parent": 2,
    "title": "five",
    "created_at": "2024-01-01 00:00:00"
  }
}
```

### Error - Nodo No Existe
```bash
GET /api/v1/nodes/999
```

### Response (404 Not Found)
```json
{
  "success": false,
  "message": "Node not found"
}
```

---

## Listar Hijos

### Request - Profundidad 1 (Solo Hijos Directos)
```bash
GET /api/v1/nodes/1/children?depth=1
Accept-Language: en
```

### Response (200 OK)
```json
{
  "success": true,
  "data": [
    {
      "id": 2,
      "parent": 1,
      "title": "two",
      "created_at": "2024-01-01 00:00:00"
    },
    {
      "id": 3,
      "parent": 1,
      "title": "three",
      "created_at": "2024-01-01 00:00:00"
    },
    {
      "id": 4,
      "parent": 1,
      "title": "four",
      "created_at": "2024-01-01 00:00:00"
    }
  ]
}
```

### Request - Profundidad 3 (Recursivo)
```bash
GET /api/v1/nodes/1/children?depth=3
Accept-Language: en
```

### Response (200 OK)
```json
{
  "success": true,
  "data": [
    {
      "id": 2,
      "parent": 1,
      "title": "two",
      "created_at": "2024-01-01 00:00:00",
      "children": [
        {
          "id": 5,
          "parent": 2,
          "title": "five",
          "created_at": "2024-01-01 00:00:00",
          "children": []
        },
        {
          "id": 6,
          "parent": 2,
          "title": "six",
          "created_at": "2024-01-01 00:00:00",
          "children": []
        }
      ]
    },
    {
      "id": 3,
      "parent": 1,
      "title": "three",
      "created_at": "2024-01-01 00:00:00",
      "children": [
        {
          "id": 7,
          "parent": 3,
          "title": "seven",
          "created_at": "2024-01-01 00:00:00",
          "children": []
        },
        {
          "id": 8,
          "parent": 3,
          "title": "eight",
          "created_at": "2024-01-01 00:00:00",
          "children": []
        },
        {
          "id": 9,
          "parent": 3,
          "title": "nine",
          "created_at": "2024-01-01 00:00:00",
          "children": []
        }
      ]
    },
    {
      "id": 4,
      "parent": 1,
      "title": "four",
      "created_at": "2024-01-01 00:00:00",
      "children": []
    }
  ]
}
```

---

## Eliminar Nodo

### Request - Nodo Sin Hijos (Éxito)
```bash
DELETE /api/v1/nodes/9
```

### Response (200 OK)
```json
{
  "success": true,
  "message": "Node deleted successfully"
}
```

### Error - Nodo Con Hijos
```bash
DELETE /api/v1/nodes/1
```

### Response (400 Bad Request)
```json
{
  "success": false,
  "message": "Cannot delete node with children"
}
```

### Error - Nodo No Existe
```bash
DELETE /api/v1/nodes/999
```

### Response (404 Not Found)
```json
{
  "success": false,
  "message": "Node not found"
}
```

---

## Ejemplos con Traducción

### Inglés (EN)
```bash
GET /api/v1/nodes/5
Accept-Language: en
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 5,
    "parent": 2,
    "title": "five",
    "created_at": "2024-01-01 00:00:00"
  }
}
```

### Español (ES)
```bash
GET /api/v1/nodes/5
Accept-Language: es
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 5,
    "parent": 2,
    "title": "cinco",
    "created_at": "2024-01-01 00:00:00"
  }
}
```

### Francés (FR)
```bash
GET /api/v1/nodes/5
Accept-Language: fr
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 5,
    "parent": 2,
    "title": "cinq",
    "created_at": "2024-01-01 00:00:00"
  }
}
```

### Comparación de Números

| ID | EN | ES | FR |
|----|----|----|-----|
| 1 | one | uno | un |
| 5 | five | cinco | cinq |
| 10 | ten | diez | dix |
| 20 | twenty | veinte | vingt |
| 50 | fifty | cincuenta | cinquante |
| 100 | one hundred | cien | cent |

---

## Ejemplos con Timezone

### UTC (Default)
```bash
GET /api/v1/nodes/1
Timezone: UTC
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "parent": null,
    "title": "one",
    "created_at": "2024-01-01 00:00:00"
  }
}
```

### America/New_York (UTC-5)
```bash
GET /api/v1/nodes/1
Timezone: America/New_York
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "parent": null,
    "title": "one",
    "created_at": "2023-12-31 19:00:00"
  }
}
```

### Europe/Madrid (UTC+1)
```bash
GET /api/v1/nodes/1
Timezone: Europe/Madrid
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "parent": null,
    "title": "one",
    "created_at": "2024-01-01 01:00:00"
  }
}
```

### Asia/Tokyo (UTC+9)
```bash
GET /api/v1/nodes/1
Timezone: Asia/Tokyo
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "parent": null,
    "title": "one",
    "created_at": "2024-01-01 09:00:00"
  }
}
```

---

## Ejemplo Completo: Crear Árbol

### 1. Crear Nodo Raíz
```bash
POST /api/v1/nodes
{
  "id": 50,
  "parent_id": null
}
```

### 2. Crear Primer Hijo
```bash
POST /api/v1/nodes
{
  "id": 51,
  "parent_id": 50
}
```

### 3. Crear Segundo Hijo
```bash
POST /api/v1/nodes
{
  "id": 52,
  "parent_id": 50
}
```

### 4. Crear Nieto
```bash
POST /api/v1/nodes
{
  "id": 53,
  "parent_id": 51
}
```

### 5. Listar Árbol Completo
```bash
GET /api/v1/nodes/50/children?depth=3
Accept-Language: es
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 51,
      "parent": 50,
      "title": "cincuenta y uno",
      "created_at": "2024-01-15 10:00:00",
      "children": [
        {
          "id": 53,
          "parent": 51,
          "title": "cincuenta y tres",
          "created_at": "2024-01-15 10:02:00",
          "children": []
        }
      ]
    },
    {
      "id": 52,
      "parent": 50,
      "title": "cincuenta y dos",
      "created_at": "2024-01-15 10:01:00",
      "children": []
    }
  ]
}
```

### 6. Intentar Eliminar Nodo con Hijos (Error)
```bash
DELETE /api/v1/nodes/50
```

**Response (400):**
```json
{
  "success": false,
  "message": "Cannot delete node with children"
}
```

### 7. Eliminar Nodo Hoja (Éxito)
```bash
DELETE /api/v1/nodes/53
```

**Response (200):**
```json
{
  "success": true,
  "message": "Node deleted successfully"
}
```

---

## Comandos cURL Completos

### Listar con Todos los Headers
```bash
curl -X GET "http://localhost:8000/api/v1/nodes?depth=2" \
  -H "Accept: application/json" \
  -H "Accept-Language: es" \
  -H "Timezone: America/Mexico_City"
```

### Crear con Headers
```bash
curl -X POST "http://localhost:8000/api/v1/nodes" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Accept-Language: fr" \
  -d '{
    "id": 60,
    "parent_id": null
  }'
```

### Eliminar
```bash
curl -X DELETE "http://localhost:8000/api/v1/nodes/60" \
  -H "Accept: application/json"
```

---

## Notas

- Todos los endpoints retornan JSON
- Los códigos de estado HTTP son estándar (200, 201, 400, 404)
- El campo `success` indica si la operación fue exitosa
- Los errores incluyen un mensaje descriptivo
- Las validaciones retornan detalles específicos en el campo `errors`
