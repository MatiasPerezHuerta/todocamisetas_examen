# TodoCamisetas API - Examen Final Backend

API RESTful desarrollada en Laravel para la empresa TodoCamisetas, mayorista B2B de camisetas de futbol. El sistema gestiona inventario, clientes, tallas disponibles y calcula el precio final de una camiseta segun el cliente que consulta.

## Stack

- PHP 8.2
- Laravel 11
- MySQL 8
- Docker y Docker Compose
- OpenAPI 3.0 / Swagger UI

## Levantar el proyecto

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
```

Servicios:

- API: `http://localhost:8081/api`
- Swagger UI: `http://localhost:8081/api/documentation`
- OpenAPI: `http://localhost:8081/swagger.yaml`
- MySQL local: `localhost:3308`

## Arquitectura de archivos

```text
todocamisetas_examen/
|-- app/
|   |-- Http/Controllers/
|   |   |-- CamisetaController.php
|   |   |-- ClienteController.php
|   |   |-- TallaController.php
|   |   |-- AdministracionController.php
|   |   `-- HealthController.php
|   |-- Models/
|   |   |-- Camiseta.php
|   |   |-- Cliente.php
|   |   `-- Talla.php
|   `-- Traits/ApiResponse.php
|-- database/
|   |-- migrations/
|   `-- seeders/DatabaseSeeder.php
|-- routes/
|   |-- api.php
|   `-- web.php
|-- docker/
|-- docker-compose.yaml
|-- swagger.yaml
`-- postman_collection.json
```

Los controladores reciben las solicitudes HTTP, validan datos, manejan excepciones y devuelven JSON consistente. Los modelos representan las tablas de base de datos y sus relaciones. Las migraciones crean la estructura relacional. `routes/api.php` expone los endpoints RESTful y `swagger.yaml` documenta rutas, parametros, request, response y errores.

## Modelo de datos

```mermaid
erDiagram
    CLIENTES }o--o{ CAMISETAS : consulta_catalogo
    CAMISETAS }o--o{ TALLAS : disponible_en

    CLIENTES {
        uuid id
        string nombre_comercial
        string rut_comercial
        string direccion
        string categoria
        string contacto_nombre
        string contacto_email
        decimal porcentaje_oferta
        boolean activo
    }

    CAMISETAS {
        uuid id
        string titulo
        string club
        string pais
        string tipo
        string color
        integer precio
        integer precio_oferta
        integer stock
        string codigo_producto
        boolean activo
    }

    TALLAS {
        uuid id
        string nombre
        string descripcion
        boolean activo
    }
```

Relaciones implementadas:

- `camiseta_talla`: relacion muchos a muchos entre camisetas y tallas.
- `camiseta_cliente`: relacion muchos a muchos entre clientes y camisetas, usada para listar camisetas por cliente y bloquear eliminacion de clientes con camisetas asociadas.

## Endpoints principales

Nota sobre enrutamiento: el enunciado escrito menciona PHP puro con expresiones regulares, pero en la clase sincronica el docente indico que el examen se trabajaria con Laravel, igual que la Evaluacion 3. Por eso el enrutamiento se implementa en `routes/api.php` con `Route::apiResource()` y rutas explicitas. En la tabla se incluye el patron equivalente que valida cada ruta.

| Patron equivalente | Metodo HTTP | Endpoint Laravel | Proposito |
| --- | --- | --- | --- |
| `^/api/?$` | GET | `/api` | Indice JSON de la API |
| `^/api/health$` | GET | `/api/health` | Verificar estado del servicio |
| `^/api/camisetas$` | GET | `/api/camisetas` | Listar camisetas con filtros |
| `^/api/camisetas$` | POST | `/api/camisetas` | Crear camiseta |
| `^/api/camisetas/[0-9a-f-]{36}$` | GET | `/api/camisetas/{id}` | Ver camiseta y opcionalmente precio final por `cliente_id` |
| `^/api/camisetas/[0-9a-f-]{36}$` | PUT/PATCH | `/api/camisetas/{id}` | Actualizar camiseta |
| `^/api/camisetas/[0-9a-f-]{36}$` | DELETE | `/api/camisetas/{id}` | Eliminar logicamente camiseta |
| `^/api/camisetas/[0-9a-f-]{36}/precio-final$` | GET | `/api/camisetas/{id}/precio-final` | Calcular precio final por cliente |
| `^/api/camisetas/[0-9a-f-]{36}/tallas$` | GET | `/api/camisetas/{id}/tallas` | Listar tallas de una camiseta |
| `^/api/camisetas/[0-9a-f-]{36}/tallas$` | PATCH | `/api/camisetas/{id}/tallas` | Asociar tallas a una camiseta |
| `^/api/clientes$` | GET | `/api/clientes` | Listar clientes |
| `^/api/clientes$` | POST | `/api/clientes` | Crear cliente |
| `^/api/clientes/[0-9a-f-]{36}$` | GET | `/api/clientes/{id}` | Ver cliente |
| `^/api/clientes/[0-9a-f-]{36}$` | PUT/PATCH | `/api/clientes/{id}` | Actualizar cliente |
| `^/api/clientes/[0-9a-f-]{36}$` | DELETE | `/api/clientes/{id}` | Eliminar cliente si no tiene camisetas asociadas |
| `^/api/clientes/[0-9a-f-]{36}/camisetas$` | GET | `/api/clientes/{id}/camisetas` | Listar camisetas por cliente |
| `^/api/clientes/[0-9a-f-]{36}/camisetas$` | PATCH | `/api/clientes/{id}/camisetas` | Asociar camisetas al cliente |
| `^/api/tallas$` | GET | `/api/tallas` | Listar tallas |
| `^/api/tallas$` | POST | `/api/tallas` | Crear talla |
| `^/api/tallas/[0-9a-f-]{36}$` | GET | `/api/tallas/{id}` | Ver talla |
| `^/api/tallas/[0-9a-f-]{36}$` | PUT/PATCH | `/api/tallas/{id}` | Actualizar talla |
| `^/api/tallas/[0-9a-f-]{36}$` | DELETE | `/api/tallas/{id}` | Eliminar talla si no esta asociada |
| `^/api/admin/estadisticas$` | GET | `/api/admin/estadisticas` | Resumen operativo |

Health:

- `GET /api/health`

Camisetas:

- `GET /api/camisetas`
- `POST /api/camisetas`
- `GET /api/camisetas/{id}`
- `PUT /api/camisetas/{id}`
- `PATCH /api/camisetas/{id}`
- `DELETE /api/camisetas/{id}`
- `GET /api/camisetas/{id}/precio-final?cliente_id={cliente_id}`
- `GET /api/camisetas/{id}/tallas`
- `PATCH /api/camisetas/{id}/tallas`

Clientes:

- `GET /api/clientes`
- `POST /api/clientes`
- `GET /api/clientes/{id}`
- `PUT /api/clientes/{id}`
- `PATCH /api/clientes/{id}`
- `DELETE /api/clientes/{id}`
- `GET /api/clientes/{id}/camisetas`
- `PATCH /api/clientes/{id}/camisetas`

Tallas:

- `GET /api/tallas`
- `POST /api/tallas`
- `GET /api/tallas/{id}`
- `PUT /api/tallas/{id}`
- `PATCH /api/tallas/{id}`
- `DELETE /api/tallas/{id}`

Administracion:

- `GET /api/admin/estadisticas`

## Reglas de negocio

- Las camisetas tienen `stock`, `codigo_producto` unico, `precio` base y opcionalmente `precio_oferta`.
- Los clientes tienen `rut_comercial` unico y validado con algoritmo de digito verificador chileno.
- Las tallas no pueden eliminarse si estan asociadas a camisetas.
- Los clientes no pueden eliminarse si tienen camisetas asociadas.
- `GET /api/clientes/{id}/camisetas` devuelve camisetas del cliente con `precio_final`.
- `GET /api/camisetas/{id}/precio-final?cliente_id=...` calcula el precio final segun categoria:
  - Cliente `Preferencial` con `precio_oferta` en la camiseta: usa `precio_oferta`.
  - Cliente `Regular` o camiseta sin `precio_oferta`: usa `precio` base.
- `porcentaje_oferta` queda almacenado como dato comercial del cliente, pero la regla evaluada por el examen se resuelve con `precio_oferta` de la camiseta.
- Las operaciones que sincronizan relaciones usan transacciones para evitar datos parciales.

## Formato de respuesta

Exito:

```json
{
  "success": true,
  "data": {}
}
```

Error:

```json
{
  "success": false,
  "message": "Los datos enviados no son validos.",
  "errors": {}
}
```

## Optimizacion

- Listados paginados con `per_page`, limitado a 50 registros.
- Filtros por `club`, `pais`, `tipo`, `talla` y `categoria`.
- Soft delete logico con campo `activo`.
- Relaciones cargadas con `with()` para reducir consultas repetidas.
- Rate limiting de 60 solicitudes por minuto en rutas API.

## Pruebas sugeridas para el video

1. Levantar Docker y ejecutar `php artisan migrate:fresh --seed`.
2. Abrir `http://localhost:8081/api/documentation`.
3. Probar `GET /api/health`.
4. Listar `GET /api/tallas`, `GET /api/clientes` y `GET /api/camisetas`.
5. Crear una camiseta con `POST /api/camisetas`.
6. Asociar camisetas a un cliente con `PATCH /api/clientes/{id}/camisetas`.
7. Listar camisetas por cliente con `GET /api/clientes/{id}/camisetas`.
8. Calcular precio final con `GET /api/camisetas/{id}/precio-final?cliente_id=...`.
9. Mostrar error controlado al intentar eliminar un cliente con camisetas asociadas.

Guion breve recomendado:

- Presentar la arquitectura: `routes/api.php`, controladores, modelos, migraciones, `swagger.yaml` y `postman_collection.json`.
- Mostrar el modelo de datos y explicar las relaciones `camiseta_talla` y `camiseta_cliente`.
- Probar CRUD de camisetas, clientes y tallas desde Swagger o Postman.
- Mostrar la regla de negocio de precio final con cliente preferencial y cliente regular.
- Mostrar validaciones: RUT invalido, SKU duplicado o eliminacion bloqueada por relacion.
- Cerrar mostrando el dashboard local, `/api/admin/estadisticas`, README y archivo ZIP.

## Entrega

Archivos importantes:

- `README.md`: documentacion del proyecto y arquitectura.
- `swagger.yaml`: contrato OpenAPI importable.
- `postman_collection.json`: coleccion Postman lista para importar.
- `docker-compose.yaml`: entorno de ejecucion.
- `dashboard-preview.png`: captura de la visualizacion local.

Pendientes administrativos antes de subir:

- Renombrar el ZIP con el nombre real del equipo si corresponde: `Eval_U3A_NOMBRE_DEL_EQUIPO.zip`.
- Indicar en la plataforma el nombre del grupo y los integrantes.
- Subir o enlazar el video explicativo solicitado por el docente.
