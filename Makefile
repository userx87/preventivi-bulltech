.PHONY: help build up down restart logs clean install test

# Default target
help:
	@echo "MSP Preventivi - Bulltech Informatica Srl"
	@echo ""
	@echo "Available commands:"
	@echo "  build     - Build Docker image"
	@echo "  up        - Start containers"
	@echo "  down      - Stop containers"
	@echo "  restart   - Restart containers"
	@echo "  logs      - Show logs"
	@echo "  clean     - Remove containers and images"
	@echo "  install   - Run installation script"
	@echo "  test      - Run Docker test script"
	@echo "  dev       - Start development server (no Docker)"
	@echo "  db-reset  - Reset database to clean state"

# Docker commands
build:
	docker-compose build

up:
	docker-compose up -d

down:
	docker-compose down

restart: down up

logs:
	docker-compose logs -f

clean:
	docker-compose down --rmi all --volumes --remove-orphans

# Development commands
dev:
	php -S localhost:8000

install:
	php install.php

test:
	./test_docker.sh

# Database management
db-reset:
	rm -f database/msp_bulltech.db
	php install.php

backup:
	./backup.sh

backup-daily:
	@echo "Setting up daily backup (requires cron)"
	@echo "Add to crontab: 0 2 * * * cd $(PWD) && ./backup.sh"
	@echo "Example: 0 2 * * * /path/to/project/backup.sh"

# Git commands
git-init:
	git init
	git add .
	git commit -m "Initial commit: MSP Preventivi system"
	git branch -M main

git-status:
	git status

git-add:
	git add .

git-commit:
	@echo "Usage: make git-commit MSG='your commit message'"
	@if [ -z "$(MSG)" ]; then \
		echo "Error: Please provide MSG variable"; \
		exit 1; \
	fi
	git commit -m "$(MSG)"

# Docker with tools
up-tools:
	docker-compose --profile tools up -d

# Production build
prod-build:
	docker-compose -f docker-compose.yml -f docker-compose.prod.yml build

prod-up:
	docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d

# Quick start
quick-start: build up
	@echo ""
	@echo "🚀 MSP Preventivi is starting up..."
	@echo "🌐 Application will be available at: http://localhost:8080"
	@echo "👤 Login with: admin / admin123"
	@echo ""
	@echo "To view logs: make logs"
	@echo "To stop: make down"

# Status check
status:
	@echo "=== Docker Containers ==="
	docker-compose ps
	@echo ""
	@echo "=== Application Health ==="
	@curl -s http://localhost:8080 > /dev/null && echo "✅ Application is responding" || echo "❌ Application is not responding"
	@echo ""
	@echo "=== Database Status ==="
	@if [ -f database/msp_bulltech.db ]; then \
		echo "✅ Database file exists"; \
		sqlite3 database/msp_bulltech.db "SELECT COUNT(*) FROM clients;" 2>/dev/null | xargs echo "📊 Clients in database:" || echo "❌ Database query failed"; \
	else \
		echo "❌ Database file not found"; \
	fi