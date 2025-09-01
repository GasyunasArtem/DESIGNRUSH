New-Item -ItemType Directory -Force -Path "docker/nginx/conf.d" | Out-Null
New-Item -ItemType Directory -Force -Path "docker/php" | Out-Null
New-Item -ItemType Directory -Force -Path "docker/mysql/data" | Out-Null

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
}

docker compose down

docker compose up -d --build

Start-Sleep -Seconds 30

docker compose exec app composer install --no-dev --optimize-autoloader

docker compose exec app php artisan key:generate

docker compose exec app php artisan migrate

docker compose exec app php artisan db:seed

docker compose exec app php artisan storage:link

docker compose exec app php artisan config:clear
docker compose exec app php artisan cache:clear
docker compose exec app php artisan view:clear

docker compose ps
