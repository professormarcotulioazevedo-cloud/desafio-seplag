# SEPLAG/SUBORC - Acompanhamento da Execucao Orcamentaria

Monorepo do desafio tecnico SEPLAG/SUBORC com API Laravel 12, frontend React 19 + Vite + TypeScript, PostgreSQL e Docker Compose.

## Como executar com Docker

```bash
docker compose up --build
```

O comando sobe:

- PostgreSQL em `localhost:5432`
- Backend Laravel em `http://localhost:8000`
- Frontend Vite em `http://localhost:5173`
- Migrations e seeders automaticamente

Credenciais:

- E-mail: `analista@seplag.rj.gov.br`
- Senha: `orcamento@2026`

## Execucao local sem Docker

Backend:

```bash
cd backend
cp .env.example .env
composer install
php artisan migrate --seed
php artisan serve --host=0.0.0.0 --port=8000
```

Frontend:

```bash
cd frontend
npm install
npm run dev
```

## Endpoints principais

- `POST /auth/login`
- `GET /dashboard`
- `GET /orgaos`
- `GET /orcamentos`
- `GET /orcamentos/{id}`
- `GET /contratos`
- `PATCH /orcamentos/{id}/revisao`
- `GET /graficos`

## Estrutura

- `backend`: API REST Laravel 12
- `backend/database/seeders/OrcamentoSeeder.php`: geracao da base ficticia a partir de `dados-referencia.json`
- `frontend`: React 19 + Vite + TypeScript
- `docker-compose.yml`: orquestracao de backend, frontend e PostgreSQL

## Decisoes arquiteturais

Foi escolhido PostgreSQL por ser robusto para consultas analiticas, agregacoes e filtros textuais com `ILIKE`, alem de ser comum em ambientes publicos e corporativos.

A autenticacao usa JWT HMAC SHA-256 implementado na propria aplicacao para evitar dependencia extra. O token contem `preferred_username`, `sub`, `iat` e `exp`. A expiracao padrao e de 120 minutos. Ao expirar, o frontend remove o token e redireciona para novo login.

O frontend usa TanStack Query para estado servidor, cache e invalidadacao apos revisao. Recharts foi escolhido para graficos por simplicidade, boa integracao com React e responsividade. A estilizacao foi feita com CSS proprio para reduzir dependencias e manter uma interface operacional, densa e adequada a analistas.

## Dados gerados

O seeder gera aproximadamente:

- 20 orgaos, incluindo um inativo e um sem orcamento
- 500 registros orcamentarios
- 300 contratos
- Casos especiais: saldo negativo, sem execucao, inconsistencia, campos nulos, contratos vencidos/encerrados/suspensos e registros revisados

## Trade-offs

- A evolucao mensal e sintetica, derivada dos totais agregados, pois o enunciado nao exige tabela transacional mensal.
- O JWT foi implementado diretamente para manter o projeto pequeno; em producao eu avaliaria Passport, Sanctum com token strategy, ou um provedor OIDC.
- O frontend prioriza telas obrigatorias e clareza operacional; testes E2E e exportacoes ficaram como proximos passos.

## Melhorias futuras

- Testes de integracao da API e testes de componentes
- Exportacao Excel/PDF
- Auditoria historica das revisoes
- Filtros avancados com combinacoes salvas
- Cache de agregacoes do dashboard
- Observabilidade e metricas de performance

## Uso de IA

Ferramentas de IA foram usadas para acelerar a montagem inicial do monorepo, estruturar controllers, seeders, telas React e documentacao. Todas as decisoes tecnicas devem ser revisadas e defendidas pelo candidato antes da entrega.
