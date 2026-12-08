# api-integradora (P2 MovilidadConecta) — puerto 8000

Combina datos de rutas, paradas e incidencias. **Solo conoce la URL de la Gateway**: no hay ninguna URL de los backends en esta aplicación ni acceso directo alternativo.

## Versiones
PHP 8.3 o superior, Composer 2, Laravel 13.

## Instalación
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve --port=8000
```
Requiere arrancar antes la Gateway (8001) y los backends (8002, 8003 y 8004).

## Variables (.env)
| Variable | Valor por defecto |
|---|---|
| `GATEWAY_URL` | `http://127.0.0.1:8001/api` |
| `SERVICIOS_TIMEOUT` | `5` (segundos) |

## Endpoints
| Método y ruta | Operación |
|---|---|
| GET `/api/movilidad?zona=` | Rutas y paradas de la zona, con las incidencias de cada ruta (por `ruta_id`) |
| GET `/api/rutas/{id}/detalle?modo=` | Ruta + paradas + incidencias. `modo=pool` usa `Http::pool()`; sin `modo` es secuencial |
| GET `/api/incidencias-activas` | Incidencias con estado `activa` |
| POST `/api/incidencias` | Valida que la ruta existe y delega la creación (422 si la ruta no existe) |
| PATCH `/api/incidencias/{id}` | Delega la actualización |

Las respuestas de consulta incluyen `resumen`, `estado_fuentes` y `advertencias`. Si falla una fuente secundaria (paradas o incidencias) devuelve **información parcial** y lo indica; si falta la ruta principal, 404.

## Errores
| Situación | Respuesta |
|---|---|
| Ruta inexistente | 404 |
| Gateway detenida | 503 |
| Timeout de la Gateway | 504 |
| Respuesta no válida | 502 |

## Experimento secuencial / pool
```bash
php artisan experimento:tiempos 1 --repeticiones=5
```
Muestra los 5 tiempos de cada modo y su mediana, alternando los modos en las mismas condiciones. Si alguna fuente falla, aborta (esos tiempos no valdrían).

Importante: `php artisan serve` y el servidor integrado de PHP atienden las peticiones de una en una, así que en local el modo concurrente puede **no** ser más rápido. Hay que documentarlo con los números reales, no suponer mejora.

## Logs
Cada llamada a la Gateway escribe en `storage/logs/laravel.log` el mismo `correlacion` que luego aparece en el log de la Gateway.

## Tests
```bash
php artisan test
```
10 pruebas con `Http::fake()`: zona, detalle (secuencial y pool), ruta inexistente, fuente caída con resultado parcial, Gateway detenida sin acceso directo, timeout, crear incidencia (con y sin ruta válida) y correlación.
