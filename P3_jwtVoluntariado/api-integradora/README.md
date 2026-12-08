# api-integradora (P3 jwtVoluntariado) — puerto 8000

Punto de entrada del cliente. No guarda datos ni tokens: reenvía por HTTP (Laravel HTTP Client) al servicio de Voluntariado y traduce los fallos.

## Versiones
PHP 8.3 o superior, Composer 2, Laravel 13.

## Instalación
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --port=8000
```
Antes hay que tener arrancado `api-voluntariado` en el puerto 8001.

## Variables (.env)
| Variable | Valor por defecto |
|---|---|
| `VOLUNTARIADO_URL` | `http://127.0.0.1:8001/api` |
| `SERVICIOS_TIMEOUT` | `5` (segundos) |

## Endpoints
| Método y ruta | Acceso | Delega en |
|---|---|---|
| POST `/api/login` | público | POST `/auth/login` |
| GET `/api/actividades?fecha=&estado=` | público | GET `/oportunidades` |
| GET `/api/actividades/{id}` | público | GET `/oportunidades/{id}` |
| GET `/api/mi-perfil` | Bearer JWT | GET `/me` |
| GET `/api/mis-actividades` | Bearer JWT | GET `/inscripciones` |
| POST `/api/inscripciones` | Bearer JWT | POST `/inscripciones` |
| PATCH `/api/inscripciones/{id}/cancelar` | Bearer JWT | PATCH `/inscripciones/{id}/cancelar` |
| POST `/api/actividades` | Bearer JWT (gestor) | POST `/oportunidades` |

Sin cabecera `Authorization` en rutas privadas responde 401 sin llamar al servicio. Los 401/403/404/409/422 del servicio se devuelven tal cual.

## Errores de dependencia
| Situación | Respuesta |
|---|---|
| Servicio detenido | 503 |
| Timeout | 504 |
| Error 5xx o respuesta que no es JSON | 502 |

Nunca se devuelven trazas internas.

## Tests
```bash
php artisan test
```
6 pruebas con `Http::fake()`: servicio caído (503), timeout (504), respuesta inválida (502), reenvío del token con 401, ausencia de token y reenvío de filtros.
