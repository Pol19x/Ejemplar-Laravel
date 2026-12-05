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
```

3. En `src/.env`, configura la conexión a MySQL (el servicio Docker se llama `mysql`):

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=test
DB_USERNAME=alumno
DB_PASSWORD=alumno
```

4. Ejecuta las migraciones y prepara los permisos:

```bash
docker compose exec php php artisan config:clear
docker compose exec php php artisan migrate
docker compose exec php bash -c "chmod -R a+rwX storage bootstrap/cache database"
```

5. Abre http://localhost:8080

## Importar usuarios de prueba

Con los contenedores activos y las migraciones ejecutadas, importa desde la raíz del proyecto en WSL:

```bash
docker compose exec -T mysql mysql --default-character-set=utf8mb4 -u alumno -palumno test < docker/scripts/users.sql
```

El fichero contiene contraseñas de ejemplo, no hashes válidos para iniciar sesión. Reemplázalas por hashes generados por Laravel si necesitas autenticar esos usuarios.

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
