# PROJECT LOCAL SETUP

## 1. DOCKER / TIMESCALEDB ISOLATION
- **COMPOSE_PROJECT_NAME:** `sams-school-timescale-stack`
- **Docker Image Setup:** Ganti image database standar di Laradock/Docker Compose menjadi `timescale/timescaledb:latest-pg16` (Postgres + TimescaleDB extension pre-installed).

## 2. DOCKER CORES EXTENSION ACTIVATION
Setiap kali database container pertama kali di-build di server self-hosted, jalankan command SQL ini sekali di konsol Postgres untuk mengaktifkan extension-nya:
```sql
CREATE EXTENSION IF NOT EXISTS timescaledb CASCADE;
```

## 3. LOCAL PORT SPECIFICATION MATRIX
- **Web Server (Nginx HTTP Reverse Proxy):** Port `8085` -> Akses lokal via `http://localhost:8085`
- **PostgreSQL Database Instance:** Port `5432` (Pastikan service postgres bawaan local machine dimatikan terlebih dahulu untuk mencegah overlapping)
- **Vite Development Asset Server:** Port `5176`

## 4. COMMAND ENGINE HARIAN (DEVELOPMENT WORKFLOW)
Jalankan perintah ini di dalam direktori root proyek melalui terminal:
- **Menyalakan Environment:** `docker compose up -d nginx postgres workspace`
- **Mematikan Environment:** `docker compose down`
- **Masuk ke Container Workspace (CLI Laravel):** `docker compose exec --user=laradock workspace bash`
- **Menjalankan Dev Assets (Tailwind Compiler):** `npm run dev`
