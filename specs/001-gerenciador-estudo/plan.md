# Implementation Plan: Gerenciador de Estudo Gamificado

**Branch**: `001-gerenciador-estudo` | **Date**: 2026-12-29 | **Spec**: [spec.md](./spec.md)

## Summary

Plataforma web para planejar estudos em um calendário, cumprir sessões cronometradas e receber XP,
moedas e neurônios, com loja de skins, histórico e leaderboard. O backend Laravel expõe uma API JSON
em três camadas (Controller, Domain e Repository) ligadas por interfaces e DTOs. O frontend Vue
consome só essa API. O servidor é a única fonte de verdade para tempo e recompensas. As decisões e
alternativas estão em [research.md](./research.md).

## Technical Context

**Language/Version**: PHP 8.5; JavaScript (módulos ES) com Node 26

**Primary Dependencies**: Laravel 13, Vue 3.5 e Vite 8 (já presentes); `firebase/php-jwt` ^7.3 e
`vue-router` ^5.7 (novas, justificadas em [research.md](./research.md))

**Storage**: MySQL 8.4

**Testing**: PHPUnit 12; testes de integração no banco MySQL `gerenciador_estudo_test`

**Target Platform**: contêineres Linux; navegadores atuais de computador e celular

**Project Type**: aplicação web (backend + frontend)

**Performance Goals**: 95% das aberturas das telas principais em até 2 s com 500 usuários simultâneos
(SC-007); recompensa visível em até 5 s após o fim da sessão (SC-006)

**Constraints**: sem e-mail; mínimo de dependências; API e frontend servidos na mesma origem; contraste
mínimo nos dois temas (FR-042)

**Scale/Scope**: 7 histórias, 46 requisitos, cerca de 10 telas e 9 tabelas

## Constitution Check

*GATE: verificado antes da Phase 0 e novamente após a Phase 1.*

| Princípio | Como o plano atende | Antes | Depois |
|-----------|---------------------|-------|--------|
| I. DDD em camadas | `Http/Controllers`, `Domain` em PHP puro e `Repositories`; models Eloquent só em `Repositories` | OK | OK |
| II. Interfaces | Interfaces de serviços e repositórios no Domain; vínculos em Service Provider | OK | OK |
| III. DTOs | Entrada e saída em classes `readonly`; `Request` e models não cruzam camadas | OK | OK |
| IV. Dependências | Dois pacotes novos, com justificativa e custo em `research.md` | OK | OK |
| V. Clean Code | Nomes do domínio iguais aos da especificação; exceções de domínio convertidas em HTTP em um só lugar | OK | OK |
| VI. Testes | Unitários sem Laravel; repositórios e endpoints em MySQL | OK | OK |
| VII. JWT | Biblioteca consolidada, atrás de interface, com assinatura, algoritmo e expiração verificados | OK | OK |

Não há violações a justificar.

## Project Structure

### Documentation (this feature)

```text
specs/001-gerenciador-estudo/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
│   ├── api.yaml        # API HTTP (OpenAPI)
│   ├── console.md      # comandos de operação
│   └── ui.md           # telas, temas e paleta
├── checklists/
└── tasks.md            # gerado por /speckit-tasks
```

### Source Code (repository root)

```text
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # um por recurso da API
│   │   ├── Middleware/         # autenticação, situação da conta, papel e sessão vencida
│   │   └── Requests/           # validação de formato
│   ├── Console/Commands/       # administrador e exclusão de contas
│   ├── Domain/
│   │   ├── Compartilhado/      # interfaces de relógio e transação, dia de estudo, exceção base
│   │   ├── Conta/
│   │   ├── Materia/
│   │   ├── Sessao/             # inclui XP, moeda e neurônio
│   │   ├── Calendario/
│   │   ├── Loja/
│   │   ├── Historico/
│   │   └── Ranking/
│   ├── Repositories/
│   │   └── Models/             # models Eloquent
│   ├── Infrastructure/         # JWT, hash, relógio, transação e senha aleatória
│   └── Providers/              # vínculos entre interface e implementação
├── database/migrations/        # esquema e catálogo de skins
├── routes/                     # api.php e console.php (agendamento)
└── tests/
    ├── Unit/Domain/
    └── Feature/                # Repositories/, Api/ e Console/

frontend/src/
├── api/                        # cliente sobre fetch
├── router/
├── estado/                     # conta, sessão e tema com reatividade nativa do Vue
├── telas/
├── componentes/                # calendário, neurônio, cronômetro
└── estilos/                    # tokens dos temas e base

compose.yaml                    # novo serviço agendador
```

Cada pasta do Domain contém suas entidades, serviço, exceções, DTOs e as interfaces do serviço e do
repositório.

**Structure Decision**: mantém os projetos `backend/` e `frontend/` existentes. `Infrastructure` não é
uma quarta camada de negócio: reúne os adaptadores técnicos que a constituição manda deixar fora do
domínio e atrás de interfaces.

## Ordem de Entrega

1. **Fundação**: esquema, camadas, tratamento de erros, tokens de tema e estrutura das telas.
2. **US1**: cadastro, login, troca de senha, exclusão de conta e redefinição por administrador.
3. **US2**: matérias, sessão, XP, moeda e grid. Primeira versão utilizável.
4. **US3 e US4**: calendário e histórico.
5. **US5, US6 e US7**: loja, leaderboard e tema salvo na conta.

A paleta e os dois temas nascem na fundação; a US7 acrescenta a preferência salva na conta.

## Riscos

- **Migração de `users`**: descarta nome e e-mail. Antes de aplicá-la fora do banco de teste, conferir
  se há contas e obter o aval do responsável pelo projeto se houver.
- **SC-007**: `artisan serve` não representa produção; a meta só pode ser comprovada em um ambiente
  equivalente ao de produção, ainda não definido.
- **SC-001, SC-002, SC-008 e SC-010**: dependem de avaliação com usuários.
- **Frontend sem testes automáticos**: coberto pelo roteiro manual de [quickstart.md](./quickstart.md).
