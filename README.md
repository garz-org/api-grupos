# PinEat · API de Grupos

API REST de **PinEat** (red social gastronómica) que gestiona los **grupos**, los **roles** dentro de cada grupo y qué **miembros** pertenecen a cada uno.

Hecha con **Laravel 8**.

## Endpoints

Todas las rutas llevan el prefijo `/api`.

### Grupos

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/grupos` | Listar grupos |
| GET | `/grupos/{id}` | Ver un grupo |
| POST | `/grupos` | Crear grupo |
| PUT / PATCH | `/grupos/{id}` | Modificar grupo |
| DELETE | `/grupos/{id}` | Eliminar grupo |

### Roles

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/roles`, `/roles/{id}` | Consultar roles |
| POST | `/roles` | Crear rol |
| PUT / PATCH | `/roles/{id}` | Modificar rol |
| DELETE | `/roles/{id}` | Eliminar rol |

### Miembros de grupos

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/personaGrupos`, `/personaGrupos/{id}` | Consultar membresías |
| GET | `/personaGrupos/personas/{id}` | Grupos de una persona |
| GET | `/personaGrupos/grupos/{id}` | Miembros de un grupo |
| POST | `/personaGrupos` | Agregar un miembro a un grupo, con su rol |
| PUT | `/personaGrupos/{id}` | Cambiar el rol de un miembro |
| DELETE | `/personaGrupos/{id}` | Quitar un miembro |

## Tecnologías

- PHP 8 / Laravel 8
- Factories y seeders para grupos, roles y membresías
- MySQL
- PHPUnit (tests de grupos, roles y membresías)
- GitHub Actions para actualizar el `CHANGELOG.md` automáticamente

## Instalación

```bash
composer install
cp .env.example .env        # completar los datos de la base de datos
php artisan key:generate
php artisan db:seed         # opcional: datos de prueba
php artisan serve --port=8001
```

La base de datos se crea con [pineatDB](https://github.com/garz-org/pineatDB).

## Tests

```bash
php artisan test
```

## Proyecto PinEat

Parte de un sistema de microservicios: [frontend](https://github.com/garz-org/diseno-web) · [api-usuarios](https://github.com/garz-org/api-usuarios) · [api-posts](https://github.com/garz-org/api-posts) · [backoffice](https://github.com/garz-org/backoffice) · [pineatDB](https://github.com/garz-org/pineatDB) · [docker](https://github.com/garz-org/docker) · [ansible](https://github.com/garz-org/ansible)

## Autores

Proyecto del grupo **GARZ**, 3.º BH de la Escuela Superior de Informática (ESI, UTU), Uruguay, 2024.

| Integrante | Rol | Trabajo principal |
|---|---|---|
| **Anna Mourelle** | Coordinadora (líder) | Infraestructura (Ansible, Docker), APIs, backoffice, frontend y base de datos |
| **Zoé Cardoso** | Sub-coordinadora | Frontend, organización del [tablero del proyecto](https://github.com/orgs/garz-org/projects/1/views/1) y plan de empresa (Formación Empresarial) |
| **Gonzalo Gaite** | Miembro | Base de datos y documentación de Análisis y Diseño de Aplicaciones |
