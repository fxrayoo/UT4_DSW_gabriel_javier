# api-gateway (P2 MovilidadConecta) — puerto 8001

Pasarela propia en Laravel. Enruta y reenvía por HTTP a los tres backends, controla errores, limita peticiones y deja trazas. No tiene lógica de negocio ni base de datos.

## Versiones
PHP 8.3 o superior, Composer 2, Laravel 13.

## Instalación
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --port=8001
```

## Registro de destinos (`config/gateway.php` + `.env`)
| Recurso | URL base (.env) | Métodos autorizados |
|---|---|---|
| `rutas` | `RUTAS_URL` = `http://127.0.0.1:8002/api` | GET |
| `paradas` | `PARADAS_URL` = `http://127.0.0.1:8003/api` | GET |
| `incidencias` | `INCIDENCIAS_URL` = `http://127.0.0.1:8004/api` | GET, POST, PATCH |

Otras variables: `GATEWAY_TIMEOUT` (segundos, 3) y `GATEWAY_LIMITE` (peticiones por minuto y IP, 60).

La Gateway nunca usa una URL, host o esquema que venga del cliente: solo el registro. No sigue redirecciones.

## Rutas
| Ruta | Qué hace |
|---|---|
| GET `/api/health` | Estado de la propia Gateway |
| GET `/api/servicios/estado` | Consulta de verdad cada backend (200 si todos ok, 503 si alguno falla) |
| GET `/api/rutas`, `/api/rutas/{id}` | Reenvío a Rutas (filtros incluidos) |
| GET `/api/paradas`, `/api/paradas/{id}` | Reenvío a Paradas |
| GET `/api/incidencias`, `/api/incidencias/{id}` | Reenvío a Incidencias |
| POST `/api/incidencias` | Reenvío con el cuerpo JSON |
| PATCH `/api/incidencias/{id}` | Reenvío con el cuerpo JSON |

## Respuestas
| Caso | Estado |
|---|---|
| Respuesta del backend 200, 201, 404 o 422 con JSON | Se traslada igual |
| Recurso no registrado o ruta con formato raro | 404 (sin llamar al backend) |
| Método no permitido para ese recurso | 405 + cabecera `Allow` |
| Backend caído | 503 |
| Timeout | 504 |
| JSON inesperado, otro estado o redirección | 502 |
| Más de `GATEWAY_LIMITE` peticiones por minuto | 429 |

## Trazabilidad
- Cada petición recibe un `X-Correlation-ID` (se reutiliza el de la integradora si es un UUID válido). Se devuelve en la respuesta y se envía al backend.
- Cada reenvío escribe una línea en `storage/logs/laravel.log` con correlación, destino, método, ruta, duración, estado y error. No se registran cuerpos ni cabeceras.

```bash
grep "correlacion" storage/logs/laravel.log
```

## Probar el límite de peticiones (429)
Solo en local. Con `GATEWAY_LIMITE=5` en el `.env` (y reiniciando el servidor):
```bash
for i in $(seq 1 8); do curl -s -o /dev/null -w "%{http_code}\n" localhost:8001/api/health; done
```
Las primeras devuelven 200 y las siguientes 429.

## Tests
```bash
php artisan test
```
10 pruebas con `Http::fake()`: reenvío con filtros, POST/PATCH, 404/405 sin llamada al backend, destino arbitrario, backend caído (503), timeout (504), JSON inesperado (502), 429, correlación y estado de servicios.
