# Mini CRM

A small CRM for collecting and processing website tickets through an embeddable widget and an admin panel.

## What you need
- Docker Desktop
- Git
- (Optional) Node.js 20+ if you do not want to build frontend assets via Docker

## Quick start (Docker)
### 1) Download the project
```powershell
git clone <REPO_URL>
cd laravel-crm
```
Replace `<REPO_URL>` with the Git URL of this repository.

### 2) Start containers
```powershell
docker compose up -d --build
```

### 3) Create the .env file
If `.env` already exists, skip this step.
```powershell
Copy-Item .env.example .env
```

### 4) Install backend dependencies and prepare the app
```powershell
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

### 5) Build frontend assets (required for styles)
Option A - without installing Node.js (use Docker):
```powershell
docker run --rm -it -v ${PWD}:/app -w /app node:20 npm install
docker run --rm -it -v ${PWD}:/app -w /app node:20 npm run build
```

Option B - if Node.js is installed on your PC:
```powershell
npm install
npm run build
```

### 6) Open the app
- Home: `http://localhost:8000/`
- Widget: `http://localhost:8000/widget`
- Login: `http://localhost:8000/login`
- Admin tickets: `http://localhost:8000/admin/tickets` (after login)

Test users (created by seeders):
- Manager: `manager@example.com` / `password`
- Admin: `admin@example.com` / `password`

## Useful commands
Stop containers:
```powershell
docker compose down
```

List containers:
```powershell
docker compose ps
```

Clear config cache (after changing `.env`):
```powershell
docker compose exec app php artisan config:clear
```

Recreate database from scratch (WARNING: deletes all data):
```powershell
docker compose exec app php artisan migrate:fresh --seed
```

## API Docs (OpenAPI)
The API specification is stored in `docs/openapi.yaml`.

To open it in Swagger UI (Docker):
```powershell
docker run --rm -p 8081:8080 -e SWAGGER_JSON=/docs/docs/openapi.yaml -v ${PWD}:/docs swaggerapi/swagger-ui
```
Then open:
`http://localhost:8081`

If you see the Petstore API, it means Swagger UI did not get the file path. Make sure you use `/docs/docs/openapi.yaml`.

## Common issues
### 'vite' is not recognized
Frontend dependencies are not installed. Run step 5 (Option A or B).

### Database connection error
The default Docker database settings are:
```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```
After updating `.env`, run:
```powershell
docker compose exec app php artisan config:clear
```

## Docs
- OpenAPI: `docs/openapi.yaml`
- Architecture: `ARCHITECTURE.md`
