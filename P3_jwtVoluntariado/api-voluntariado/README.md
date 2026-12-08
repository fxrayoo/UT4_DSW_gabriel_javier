# api-voluntariado (P3 jwtVoluntariado) — puerto 8001

Servicio protegido con **JWT**. Emite y valida los tokens, guarda usuarios, oportunidades e inscripciones (SQLite propia) y comprueba el rol. La clave de firma solo existe aquí.

## Versiones
- PHP 8.3 o superior, Composer 2, extensiones `pdo_sqlite`, `mbstring`, `xml`, `curl`
- Laravel 13
- Biblioteca JWT: `firebase/php-jwt` 6.11.1 (mantenida por Firebase/Google, HS256)

## Instalación
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:clave          # genera JWT_SECRET en el .env
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve --port=8001
```

## Variables (.env)
| Variable | Para qué |
|---|---|
| `JWT_SECRET` | Clave de firma (la genera `php artisan jwt:clave`) |
| `JWT_EMISOR` | Claim `iss` (por defecto `api-voluntariado`) |
| `JWT_AUDIENCIA` | Claim `aud` (por defecto `jwt-voluntariado`) |
| `JWT_TTL` | Duración del token en segundos (3600) |
| `JWT_TOLERANCIA` | Margen de reloj en segundos (5) |

## Datos de prueba
Contraseña de todos: `secreto123`

| Usuario | Email | Rol |
|---|---|---|
| Ana Pérez | ana@voluntariado.test | usuario |
| Luis Gómez | luis@voluntariado.test | usuario |
| Marta Gestora | marta@voluntariado.test | gestor |

6 oportunidades (la nº 5 sin plazas) y 4 inscripciones.

## Endpoints
| Método y ruta | Acceso | Respuestas |
|---|---|---|
| POST `/api/auth/login` | público | 200 `{access_token, token_type, expires_in}` · 401 · 422 |
| GET `/api/oportunidades?fecha=&estado=` | público | 200 |
| GET `/api/oportunidades/{id}` | público | 200 · 404 |
| GET `/api/me` | JWT | 200 · 401 |
| GET `/api/inscripciones` | JWT (solo propias) | 200 · 401 |
| POST `/api/inscripciones` `{oportunidad_id}` | JWT | 201 · 404 · 409 (duplicada o sin plazas) · 422 |
| PATCH `/api/inscripciones/{id}/cancelar` | JWT | 200 · 404 (ajena o inexistente) · 409 (ya cancelada) |
| POST `/api/oportunidades` | JWT, solo gestor | 201 · 403 · 422 |

## Cómo se valida el token
1. Se verifica la **firma** con HS256 (el algoritmo va fijo en el código, no se lee de la cabecera).
2. Se comprueban `iss`, `aud`, `sub`, `iat` y `exp` (presencia y tipo) y que el usuario `sub` exista.
3. Las claves usadas no llevan datos sensibles: solo ids, fechas, emisor y audiencia.
4. El rol sale de la base de datos con el usuario del token, nunca del cuerpo de la petición.

Los tokens no se guardan, así que no hay revocación anticipada: solo caducan (`exp`).

## Tests
```bash
php artisan test
```
11 pruebas: login, token sin/con firma válida, caducado, `iss`/`aud` incorrectos, inscripción, 409, acceso ajeno, cancelación repetida, rol, 422 y filtros.
