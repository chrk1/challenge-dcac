# challenge-dcac

Monorepo de challenge técnico deCampoaCampo:

## Tech Stack

### Frontend:

- HTML
- CSS
- JS

### Backend:

- PHP 8
- Composer ([PSR-4](https://www.php-fig.org/psr/psr-4/), [PSR-12](https://www.php-fig.org/psr/psr-12/), PHPUnit, php_codesniffer)

### Infra:

- Docker
- Docker compose
- NGINX (frontend & backend)

## Ejecucion

Crear `.env` desde la template si todavía no existe:
```bash
cp .env.example .env
```

1. Instalación de dependencias
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml run --rm composer install
```

2. Compilar imagen docker y ejecución:
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build
```

3. Luego abrir el navegador en localhost:8080 (frontend servido por php) o localhost:5100 (frontend servido por nginx)

## Tests y estilo

Ejecuta estos comandos desde la raíz del repositorio:

- Ejecutar los tests de PHPUnit:
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml run --rm composer run-script test
```

- Revisar el estilo de código:
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml run --rm composer run-script cs-check
```

- Corregir los problemas de estilo:
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml run --rm composer run-script cs-fix
```

Los scripts `cs-check` y `cs-fix` analizan actualmente los archivos de `backend/src`.

- Ejecución sin instalación (opcional):
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d
```

- Compilar imagen docker y ejecutar de manera forzosa (opcional):
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build --force-recreate
```
