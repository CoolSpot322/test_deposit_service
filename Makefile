build:
	sudo docker compose build

up:
	sudo docker compose up -d

down:
	sudo docker compose down

ps: 
	sudo docker compose ps

php-bash:
	sudo docker exec -it Laravel-php bash

psql-bash:
	sudo docker exec -it Laravel-db psql -U jti-user -d jti-db

redis-cli:
	sudo docker exec -it Laravel-valkey redis-cli