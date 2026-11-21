.PHONY: help install dev check pint pint-test analyse test build audit scribe llms sitemap up down logs fresh

help: ## Muestra los comandos disponibles
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-15s\033[0m %s\n", $$1, $$2}'

install: ## Instalación guiada del proyecto
	php artisan project:install

dev: ## Arranca servidor, colas, logs y Vite en local
	composer run dev

check: ## Ejecuta el Quality Gate completo (Pint + PHPStan + PHPUnit en PostgreSQL 18)
	composer run check

pint: ## Formatea el código PHP según pint.json
	composer run pint

pint-test: ## Comprueba el formato PHP sin modificar archivos
	composer run pint:test

analyse: ## Ejecuta análisis estático PHPStan / Larastan
	composer run analyse

test: ## Ejecuta la suite PHPUnit compacta sobre PostgreSQL 18
	php artisan test --compact

build: ## Compila los assets frontend (Tailwind CSS v4 + Filament theme + Vite)
	pnpm run build

audit: ## Ejecuta auditoría de vulnerabilidades en Composer y pnpm
	composer audit
	pnpm audit

scribe: ## Regenera la documentación API Scribe con ejemplos sintéticos (sin leer BD real)
	php artisan scribe:generate --force

llms: ## Regenera public/llms.txt
	php artisan llms:generate

sitemap: ## Regenera public/sitemap.xml
	php artisan sitemap:generate

up: ## Levanta el entorno Docker Compose (incluyendo Mailpit en :8025)
	docker compose up -d

down: ## Detiene los contenedores Docker Compose
	docker compose down

logs: ## Muestra logs en vivo de Docker Compose
	docker compose logs -f

fresh: ## Reinicia BD local e inserta datos corporativos de muestra (bloqueado en producción)
	php artisan project:dummy --fresh
