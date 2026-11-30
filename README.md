# Horizonte Azul Viajes

Web de una agencia de viajes hecha con Laravel y Docker (PHP, Nginx y MySQL).

## Requisitos
- Docker Desktop
- WSL 2 (en Windows)

## Puesta en marcha

1. Clona el repositorio (en Windows, hazlo dentro de Ubuntu/WSL, no en `C:\`, por temas de rendimiento):

```bash
git clone https://github.com/Pol19x/Ejemplar-Laravel.git
cd Ejemplar-Laravel
```

2. Levanta los contenedores y prepara Laravel:

```bash
docker compose up --build -d
docker compose exec php bash -c "composer install"
docker compose exec php bash -c "cp .env.example .env && php artisan key:generate"
docker compose exec php bash -c "touch database/database.sqlite && php artisan migrate"
docker compose exec php bash -c "chmod -R a+rwX storage bootstrap/cache database"
```

3. Abre http://localhost:8080

## Parar el entorno
```bash
docker compose down
```

## Problemas habituales
- **Puerto ocupado**: si el `8080` o el `3307` están en uso, cambia el puerto de la izquierda en `docker-compose.yml` (por ejemplo `"8081:80"`).

## Páginas
Inicio, Sobre nosotros, Servicios y Contacto.

## Autor
Pol Fernández
