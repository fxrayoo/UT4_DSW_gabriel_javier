UT4 DSW - Proyectos de investigacion

Javier Moreno Pablo y Gabriel Sanchez Quintana 2ºA DAW

ESTRUCTURA:

P1_BiblioConecta: integradora + api de biblioteca (con Sanctum) + api de agenda
P2_MovilidadConecta: integradora + gateway + api de rutas, paradas e incidencias
P3_jwtVoluntariado: integradora + api de voluntariado (con JWT)


Cada proyecto tiene su coleccion de Postman en su carpeta.

NECESITAMOS
PHP 8.3
Composer
Laravel 13
SQLite
Como arrancarlo

Para arrancarlo debemos tener:

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed


En el P3, en api-voluntariado hay que hacer tambien php artisan jwt:clave antes del migrate.

Despues cada aplicacion se arranca en una terminal distinta con php artisan serve --port=...

Los puertos son:

P1:

api-integradora: 8000
api-biblioteca: 8001
api-agenda: 8002

P2:

api-integradora: 8000
api-gateway: 8001
api-rutas: 8002
api-paradas: 8003
api-incidencias: 8004

P3:

api-integradora: 8000
api-voluntariado: 8001

Como los tres proyectos usan los mismos puertos hay que arrancarlos de uno en uno (IMPORTANTE: apagar el anterior antes de arrancar el siguiente).

Usuarios de prueba (P1)
ana@example.test
luis@example.test
javier@example.test

La contraseña de todos es: password

Tests

Dentro de cada aplicacion:

php artisan test