# Gerenciador de Estudo

- `backend/`: API em Laravel 13 (PHP 8.5)
- `frontend/`: Vue 3 com Vite (Node 26)
- MySQL 8.4 e phpMyAdmin

## Subir

```sh
cp .env.example .env
docker compose up -d --wait
```

Na primeira vez são instaladas as dependências, gerado o `backend/.env` e executadas as migrations.

| Serviço    | Endereço              |
|------------|-----------------------|
| Vue        | http://localhost:5173 |
| API        | http://localhost:8000 |
| phpMyAdmin | http://localhost:8080 |
| MySQL      | localhost:3306        |

As credenciais do banco estão em `.env` e `backend/.env` e devem coincidir nos dois.

## Comandos

```sh
docker compose exec api php artisan migrate
docker compose exec api php artisan test
docker compose logs -f
docker compose down      # para tudo e mantém os dados
```
