mkdir -p docker/nginx/conf.d
mkdir -p docker/php
mkdir -p docker/mysql/data

if [ ! -f .env ]; then
    cp .env.example .env
fi

docker-compose down

docker-compose up -d --build

sleep 30

docker-compose exec app composer install --no-dev --optimize-autoloader

docker-compose exec app php artisan key:generate

docker-compose exec app php artisan migrate

docker-compose exec app php artisan db:seed

docker-compose exec app php artisan storage:link

docker-compose exec app php artisan config:clear
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan view:clear

docker-compose ps
