# P2 · MovilidadConecta

Cinco aplicaciones Laravel 13:

```
Cliente → api-integradora (8000) → api-gateway (8001) ─┬─ api-rutas (8002)
                                                       ├─ api-paradas (8003)
                                                       └─ api-incidencias (8004)
```

| App | Puerto | Responsabilidad |
|---|---|---|
| `api-integradora` | 8000 | Combinar datos; solo conoce la Gateway |
| `api-gateway` | 8001 | Enrutar, reenviar, limitar, registrar |
| `api-rutas` / `api-paradas` / `api-incidencias` | 8002 / 8003 / 8004 | Datos propios (cada una con su BD) |

## Arranque
Cada una en su terminal con `php artisan serve --port=<puerto>`, en este orden: backends, Gateway e integradora. Instalación y variables en el README de cada aplicación.

> Los proyectos del ZIP comparten los puertos 8000-8004: se ejecutan de uno en uno.

## Pruebas
- Automáticas: `php artisan test` en cada aplicación.
- Manuales: importar `MovilidadConecta_Gateway.postman_collection.json` (variables `gateway` e `integradora`).

<!-- Los README de api-rutas, api-paradas y api-incidencias (backends) se completan aparte -->
