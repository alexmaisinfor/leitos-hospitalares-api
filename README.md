# API de Gerenciamento de Leitos Hospitalares

API REST em Laravel 11 para controlar ocupacao, desocupacao, transferencia e consulta de leitos hospitalares.

## Setup com Docker

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app cp .env.example .env
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

A API ficara disponivel em:

```text
http://localhost:8000
```

O MySQL fica exposto no host em `localhost:3307`, com banco `leitos_hospitalares`, usuario `leitos` e senha `secret`.

## Setup local sem Docker

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Se rodar sem Docker, ajuste `DB_HOST`, `DB_USERNAME` e `DB_PASSWORD` no `.env`.

## Endpoints

```http
GET    /api/beds
GET    /api/beds/{bed}/status
POST   /api/beds/{bed}/occupy
DELETE /api/beds/{bed}/vacate
POST   /api/patients/{patient}/transfer
GET    /api/patients/search-bed?cpf={cpf}
```

## Exemplos

Ocupar leito:

```json
{
  "patient_id": 1
}
```

ou:

```json
{
  "cpf": "12345678901"
}
```

Transferir paciente:

```json
{
  "new_bed_id": 2
}
```

## Testes

```bash
docker compose exec app vendor/bin/phpunit --testdox
```

As regras criticas sao protegidas por transacoes, `lockForUpdate()` e indices unicos em `bed_occupations.bed_id` e `bed_occupations.patient_id`.
