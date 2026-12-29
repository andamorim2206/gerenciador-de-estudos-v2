# Data Model: Gerenciador de Estudo Gamificado

Instantes são `DATETIME(3)` em UTC. Identificadores são `BIGINT` sem sinal, salvo indicação. As
decisões por trás do modelo estão em [research.md](./research.md).

## usuarios

A migration renomeia a tabela `users`, substitui `name` e `email` por `nome_usuario` e remove
`email_verified_at`, `remember_token` e as tabelas `password_reset_tokens` e `sessions`, sem uso.

| Campo | Tipo | Regras |
|-------|------|--------|
| id | id | PK |
| nome_usuario | varchar(20) | único sem diferenciar maiúsculas; `^[A-Za-z0-9_]{3,20}$` |
| senha | varchar(255) | hash; texto original com 8 caracteres ou mais |
| papel | varchar(20) | `comum` (padrão) ou `administrador` |
| xp_total | int sem sinal | padrão 0 |
| xp_atingido_em | datetime, nulo | `termina_em` da última sessão que somou XP; desempata o ranking |
| saldo_moedas | int sem sinal | padrão 0 |
| skin_ativa_id | FK skins | padrão: skin gratuita |
| tema | varchar(10), nulo | `claro`, `escuro` ou nulo (segue o aparelho) |
| tentativas_login | tinyint | falhas consecutivas |
| bloqueado_ate | datetime, nulo | |
| senha_temporaria_expira_em | datetime, nulo | preenchido enquanto a senha for temporária |
| senha_temporaria_usada_em | datetime, nulo | impede o segundo login |
| exclusao_pedida_em | datetime, nulo | |
| criado_em, atualizado_em | datetime | |

Índice: `(xp_total DESC, xp_atingido_em, id)`.

**Situação derivada**, nesta ordem de precedência:

1. `exclusao_pedida_em` há 30 dias ou mais → não pode entrar; aguarda a tarefa diária.
2. `senha_temporaria_expira_em` preenchido → `troca_de_senha_obrigatoria`.
3. `exclusao_pedida_em` preenchido → `em_exclusao`.
4. Demais casos → `ativa`.

## acessos

| Campo | Tipo | Regras |
|-------|------|--------|
| id | char(36) | PK aleatória; vai no `jti` do JWT |
| usuario_id | FK usuarios | indexado |
| criado_em, expira_em | datetime | expira 12 horas após a criação |

Encerrar um acesso é apagar a linha. Acessos vencidos são removidos pela tarefa diária.

## materias

| Campo | Tipo | Regras |
|-------|------|--------|
| id | id | PK |
| usuario_id | FK usuarios | |
| nome | varchar(60) | 1 a 60 caracteres, sem espaços nas pontas |
| cor | varchar(20) | uma das 8 chaves de [ui.md](./contracts/ui.md) |
| arquivada_em | datetime, nulo | |
| nome_ativo | gerada, virtual | `nome` se não arquivada; senão nulo |

Único: `(usuario_id, nome_ativo)`, sem diferenciar maiúsculas, mas diferenciando acentos.

**Transição**: ativa → arquivada, sem volta nesta versão. Exige que não haja sessão em andamento e apaga
os estudos pendentes de hoje em diante. Os não realizados e concluídos permanecem.

## estudos_planejados

| Campo | Tipo | Regras |
|-------|------|--------|
| id | id | PK |
| usuario_id | FK usuarios | |
| materia_id | FK materias | ativa e do mesmo usuário ao criar ou editar |
| dia | date | hoje ou futuro ao criar ou mover |
| duracao_minutos | tinyint sem sinal | 15, 25, 30 ou 90 |
| concluido_em | datetime, nulo | |

Índice: `(usuario_id, dia)`.

**Situação derivada**: `concluido` se `concluido_em` estiver preenchido; `pendente` se `dia` for hoje ou
futuro, ou se houver sessão em andamento iniciada por ele; `nao_realizado` nos demais casos.

Só estudos pendentes e sem sessão em andamento podem ser editados, movidos ou excluídos.

## sessoes_de_estudo

| Campo | Tipo | Regras |
|-------|------|--------|
| id | id | PK |
| usuario_id | FK usuarios | |
| materia_id | FK materias | ativa e do mesmo usuário ao iniciar |
| estudo_planejado_id | FK, nulo | apagar o plano torna o campo nulo |
| duracao_minutos | tinyint sem sinal | imutável |
| xp | smallint sem sinal | definido no início conforme a duração |
| iniciada_em | datetime | relógio do servidor |
| termina_em | datetime | `iniciada_em` + duração |
| situacao | varchar(20) | `em_andamento`, `concluida` ou `cancelada` |
| cancelada_em | datetime, nulo | |
| usuario_em_andamento | gerada, virtual | `usuario_id` se em andamento; senão nulo |

Único: `usuario_em_andamento`. Índices: `(usuario_id, situacao, termina_em)` e
`(situacao, termina_em)`.

A coluna gerada é virtual porque o MySQL restringe ações em cascata sobre a coluna-base de colunas
geradas armazenadas.

| Duração | XP | Tamanho do neurônio |
|---------|----|---------------------|
| 15 min | 15 | 1 |
| 25 min | 30 | 2 |
| 30 min | 40 | 3 |
| 90 min | 150 | 4 |

**Transições**:

- (início) → `em_andamento`: não há outra em andamento. Se vier de um plano, ele é de hoje, pendente e
  define matéria e duração.
- `em_andamento` → `concluida`: agora ≥ `termina_em`. Na mesma transação: soma XP e 1 moeda, registra a
  movimentação e conclui o plano vinculado.
- `em_andamento` → `cancelada`: agora < `termina_em`. Sem recompensa; o plano deixa de estar em uso.
- `concluida` e `cancelada` são finais.

**Neurônio** não é tabela: é uma sessão `concluida`, com data `termina_em` e tamanho dado pela duração.

## movimentacoes_moedas

| Campo | Tipo | Regras |
|-------|------|--------|
| id | id | PK |
| usuario_id | FK usuarios | |
| quantidade | int | +1 no ganho; negativo na compra |
| sessao_id | FK, nulo, único | preenchido no ganho |
| skin_id | FK, nulo | preenchido na compra |
| ocorrida_em | datetime | |

Único: `(usuario_id, skin_id)`. Exatamente um entre `sessao_id` e `skin_id` é preenchido.

**Invariante**: `usuarios.saldo_moedas` = soma de `quantidade` do usuário, sempre ≥ 0.

## skins

| Campo | Tipo | Regras |
|-------|------|--------|
| id | id | PK |
| chave | varchar(30) | única; identifica a arte no frontend |
| nome | varchar(40) | |
| preco | smallint sem sinal | 0 na padrão; 3 a 30 nas demais |
| padrao | boolean | verdadeiro em exatamente uma |
| ordem | smallint | ordem na loja |

Catálogo inicial, inserido por migration: Clássica (0), Floresta (3), Oceano (6), Aurora (12),
Galáxia (20) e Dourada (30).

## skins_adquiridas

| Campo | Tipo | Regras |
|-------|------|--------|
| usuario_id, skin_id | FK | PK composta |
| adquirida_em | datetime | |

A skin padrão pertence a todos e não gera linha. Só uma skin padrão ou adquirida pode ser ativada.

## redefinicoes_senha

| Campo | Tipo | Regras |
|-------|------|--------|
| id | id | PK |
| administrador_id | FK usuarios, nulo | |
| conta_id | FK usuarios, nulo | |
| ocorrida_em | datetime | |

Quando uma das contas é excluída, a referência a ela fica nula e o registro permanece.

## Exclusão definitiva

Numa transação por conta: movimentações, sessões, estudos planejados, matérias, skins adquiridas e
acessos são apagados nessa ordem; depois, o usuário. A ordem é explícita, sem depender de cascatas do
banco. O pedido de exclusão conclui antes a sessão vencida, se houver, e cancela a que estiver em
andamento.

## Leaderboard

Contas com `xp_total` > 0 e sem exclusão pedida, por `xp_total` decrescente, `xp_atingido_em` crescente
e `id`. A posição própria é 1 mais a quantidade de contas à frente nessa ordem.
