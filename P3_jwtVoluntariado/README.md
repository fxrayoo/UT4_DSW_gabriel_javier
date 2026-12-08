# P3 · jwtVoluntariado

Dos aplicaciones Laravel 13 que se comunican por HTTP:

```
Cliente → api-integradora (8000) → api-voluntariado (8001) → SQLite propia
```

| App | Puerto | Responsabilidad |
|---|---|---|
| `api-integradora` | 8000 | Delegar login, reenviar el Bearer, consultas y escrituras |
| `api-voluntariado` | 8001 | Emitir y validar JWT, autorización por rol y persistencia |

## Arranque (en este orden, cada una en su terminal)
1. `api-voluntariado`: `composer install`, `.env`, `php artisan key:generate`, `php artisan jwt:clave`, `touch database/database.sqlite`, `php artisan migrate:fresh --seed`, `php artisan serve --port=8001`
2. `api-integradora`: `composer install`, `.env`, `php artisan key:generate`, `php artisan serve --port=8000`

Los detalles están en el README de cada aplicación.

> Los proyectos del ZIP comparten los puertos 8000-8004: se ejecutan **de uno en uno** (para el servidor del proyecto anterior antes de arrancar este).

## Pruebas
- Automáticas: `php artisan test` dentro de cada aplicación (11 + 6).
- Manuales: importar `jwtVoluntariado.postman_collection.json`. Ejecutar primero los tres logins: guardan los tokens en variables de la colección.

## Biblioteca JWT
`firebase/php-jwt` 6.11.1: biblioteca estándar de PHP, mantenida, con soporte de HS256 y comprobación de `exp`/`nbf`. No se implementa criptografía propia.
