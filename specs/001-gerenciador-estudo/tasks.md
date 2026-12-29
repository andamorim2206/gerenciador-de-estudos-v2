# Tasks: Gerenciador de Estudo Gamificado

**Input**: Design documents from `/specs/001-gerenciador-estudo/`

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/, quickstart.md

**Tests**: obrigatórios. O Princípio VI da constituição exige testes unitários para regras de negócio e
de integração para repositórios e endpoints.

**Organization**: tarefas agrupadas por história de usuário, na ordem de prioridade da especificação.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: pode ser feita em paralelo com as tarefas [P] vizinhas (arquivos diferentes, sem depender
  delas)
- **[Story]**: história a que a tarefa pertence
- Citações como `data-model.md` `usuarios.papel` apontam para a regra canônica do campo

## Convenções

- Backend em `backend/`, com testes em `backend/tests/Unit` e `backend/tests/Feature`; frontend em
  `frontend/src/`.
- `Repositories/Models/` guarda os models Eloquent, que nunca saem da camada Repository.
- Endpoints, códigos de erro e formatos seguem `contracts/api.yaml`; telas seguem `contracts/ui.md`.
- Em cada história, os testes são escritos primeiro e devem falhar antes da implementação.
- Todo teste em `Feature/Api/` cobre, para cada endpoint: sucesso; 401 sem acesso válido, se for
  protegido; 422 para entrada inválida, se receber dados; e 404 para recurso de outro usuário, se receber
  um identificador de recurso próprio. As tarefas citam só os casos adicionais.
- O Domain decide regras e valores (recompensas, preços, permissões) e abre a transação pela interface
  `Transacao`. O Repository só trava, lê e grava o que recebe, sem abrir transação nem calcular valores.
- Testes com conexões simultâneas gravam de verdade: não rodam dentro da transação de teste do Laravel,
  usam uma segunda conexão ou processo e limpam as tabelas ao final, mesmo em caso de falha, mantendo o
  catálogo de skins.

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: dependências, configuração e limpeza do esqueleto

- [ ] T001 Conferir se `users` do banco de desenvolvimento definido em `compose.yaml` tem contas e, se houver, parar e obter o aval do responsável. Fazer isto antes de T016: `docker/php/entrypoint.sh` aplica migrations sozinho quando a API reinicia
- [ ] T002 Instalar `firebase/php-jwt` ^7.3 em `backend/composer.json` e `backend/composer.lock`
- [ ] T003 [P] Instalar `vue-router` ^5.7 em `frontend/package.json` e `frontend/package-lock.json`
- [ ] T004 [P] Configurar `JWT_SECRET` e cookie seguro em `backend/config/jwt.php`, `backend/.env.example` e `backend/phpunit.xml` (valor só de teste); gerar o segredo em `docker/php/entrypoint.sh` quando faltar, como já ocorre com `APP_KEY`
- [ ] T005 Definir `pt_BR` como idioma em `backend/config/app.php` e `backend/.env.example` e traduzir as mensagens de validação usadas em `backend/lang/pt_BR/validation.php`; manter o fuso em UTC (depende de T004)
- [ ] T006 Remover o que não será usado: `backend/app/Models/User.php`, `backend/database/factories/UserFactory.php`, os testes de exemplo em `backend/tests/` e o comando `inspire` de `backend/routes/console.php`; ajustar as referências em `backend/config/auth.php` e `backend/database/seeders/DatabaseSeeder.php`. Na mesma mudança, remover `fakerphp/faker` de `backend/composer.json` e `backend/composer.lock`, pois a factory é seu único uso, e as opções dele em `backend/config/app.php` e `backend/.env.example`

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: base das camadas, conta, autenticação e temas

**⚠️ CRITICAL**: nenhuma história começa antes do fim desta fase

### Testes da fundação

- [ ] T007 [P] Criar teste que falha se `backend/app/Domain` importar `Illuminate`, HTTP ou outra camada, em `backend/tests/Unit/ArquiteturaTest.php`
- [ ] T008 [P] Testar a virada do dia em Brasília e as quatro durações com XP e tamanho em `backend/tests/Unit/Domain/Compartilhado/DiaDeEstudoTest.php` e `backend/tests/Unit/Domain/Compartilhado/DuracaoTest.php`
- [ ] T009 [P] Testar emissão e recusa de JWT com assinatura inválida, outro algoritmo, vencido e segredo ausente ou curto em `backend/tests/Feature/Infrastructure/EmissorDeTokenJwtTest.php`

### Domínio e infraestrutura

- [ ] T010 [P] Criar `Relogio`, `Transacao` (interfaces), `DiaDeEstudo` e `ExcecaoDeDominio` (com código estável) em `backend/app/Domain/Compartilhado/`
- [ ] T011 [P] Criar o enum `Duracao` com XP e tamanho do neurônio em `backend/app/Domain/Compartilhado/Duracao.php`, conforme a tabela de duração de `data-model.md`
- [ ] T012 [P] Criar as interfaces `EmissorDeToken`, `HashDeSenha` e `GeradorDeSenha` em `backend/app/Domain/Conta/`
- [ ] T013 Implementar `RelogioDoSistema`, `TransacaoDoBanco`, `EmissorDeTokenJwt`, `HashDeSenhaLaravel` e `GeradorDeSenhaAleatoria` em `backend/app/Infrastructure/` (depende de T002, T004, T010, T012)
- [ ] T014 Criar `backend/app/Providers/DominioServiceProvider.php` com os vínculos de interface e registrá-lo em `backend/bootstrap/providers.php` (depende de T013)

### Banco e erros

- [ ] T015 Criar a tabela e o catálogo inicial de skins em `backend/database/migrations/2026_12_30_000001_create_skins_table.php`, conforme `data-model.md` `skins.chave`, `skins.nome`, `skins.preco`, `skins.padrao` e `skins.ordem`
- [ ] T016 Transformar `users` em `usuarios` e remover as tabelas sem uso em `backend/database/migrations/2026_12_30_000002_transform_users_into_usuarios.php`, conforme `data-model.md` `usuarios.nome_usuario`, `usuarios.senha`, `usuarios.papel`, `usuarios.xp_total`, `usuarios.xp_atingido_em`, `usuarios.saldo_moedas`, `usuarios.skin_ativa_id`, `usuarios.tema`, `usuarios.tentativas_login`, `usuarios.bloqueado_ate`, `usuarios.senha_temporaria_expira_em`, `usuarios.senha_temporaria_usada_em`, `usuarios.exclusao_pedida_em`, `usuarios.criado_em` e `usuarios.atualizado_em` (depende de T001, T006, T015)
- [ ] T017 Criar a tabela de acessos em `backend/database/migrations/2026_12_30_000003_create_acessos_table.php`, conforme `data-model.md` `acessos.id`, `acessos.usuario_id`, `acessos.criado_em` e `acessos.expira_em` (depende de T016)
- [ ] T018 Criar os models `Usuario`, `Acesso` e `Skin` em `backend/app/Repositories/Models/` (depende de T017)
- [ ] T019 Converter `ExcecaoDeDominio`, validação, rota ou recurso inexistente e falha interna no schema `Erro` em `backend/app/Http/RespostaDeErro.php`, ligado em `backend/bootstrap/app.php`; falhas internas vão para o log sem expor detalhes nem senhas (depende de T010)
- [ ] T020 Criar relógio controlável em `backend/tests/Dubles/RelogioFixo.php` e auxiliares de criação de contas e login em `backend/tests/TestCase.php` (depende de T014, T018)

### Base do frontend

- [ ] T021 [P] Criar os tokens dos dois temas e os estilos base, com foco visível e movimento reduzido, em `frontend/src/estilos/tokens.css` e `frontend/src/estilos/base.css`, com os valores de `contracts/ui.md`
- [ ] T022 [P] Criar o estado do tema (aparelho, escolha local e padrão claro) em `frontend/src/estado/tema.js` e aplicá-lo antes da primeira pintura em `frontend/index.html`
- [ ] T023 [P] Criar o cliente sobre `fetch`, que converte o schema `Erro` e avisa quando o acesso termina, em `frontend/src/api/cliente.js`
- [ ] T024 Criar os componentes comuns `BotaoTema.vue`, `DialogoConfirmacao.vue`, `CampoFormulario.vue` e `EstadoDaTela.vue` (carregando, vazio e erro) em `frontend/src/componentes/` (depende de T021, T022)
- [ ] T025 Montar a estrutura com navegação responsiva e botão de tema em `frontend/src/App.vue`, `frontend/src/main.js` e `frontend/src/router/index.js` (depende de T003, T023, T024)

**Checkpoint**: testes da fundação passam, a página abre nos dois temas e as migrations rodam no banco de
teste.

---

## Phase 3: User Story 1 - Criar conta e entrar (Priority: P1) 🎯 MVP

**Goal**: conta sem e-mail, acesso por aparelho, troca e redefinição de senha e exclusão com 30 dias para
desistir.

**Independent Test**: cadastrar, sair, entrar, recuperar o acesso com uma senha temporária e pedir e
desistir da exclusão.

### Tests for User Story 1 ⚠️

- [ ] T026 [P] [US1] Testar situação da conta e sua precedência, nome de usuário e senha em `backend/tests/Unit/Domain/Conta/ContaTest.php`
- [ ] T027 [P] [US1] Testar login, bloqueio após 5 falhas, conta inexistente, senha temporária vencida ou já usada e saída por aparelho em `backend/tests/Unit/Domain/Conta/AcessoServiceTest.php`
- [ ] T028 [P] [US1] Testar cadastro, troca de senha, definição após senha temporária, redefinição e pedido e desistência da exclusão em `backend/tests/Unit/Domain/Conta/ContaServiceTest.php`, `backend/tests/Unit/Domain/Conta/RedefinicaoDeSenhaServiceTest.php` e `backend/tests/Unit/Domain/Conta/ExclusaoDeContaServiceTest.php`
- [ ] T029 [P] [US1] Testar os repositórios de conta, acesso e redefinição no MySQL, incluindo nome único sem diferenciar maiúsculas, em `backend/tests/Feature/Repositories/ContaRepositoryTest.php`, `backend/tests/Feature/Repositories/AcessoRepositoryTest.php` e `backend/tests/Feature/Repositories/RedefinicaoDeSenhaRepositoryTest.php`
- [ ] T030 [P] [US1] Testar `/cadastro`, `/login`, `/logout` e os atributos do cookie em `backend/tests/Feature/Api/AcessoTest.php`
- [ ] T031 [P] [US1] Testar `/conta`, `/conta/senha`, `/conta/senha-temporaria`, `/conta/exclusao` e as restrições por situação em `backend/tests/Feature/Api/ContaTest.php`
- [ ] T032 [P] [US1] Testar `/admin/contas/{nome_usuario}` e `/admin/contas/{nome_usuario}/redefinicao-senha` com administrador, conta comum e visitante em `backend/tests/Feature/Api/AdminTest.php`
- [ ] T033 [P] [US1] Testar os três comandos de `contracts/console.md`, incluindo o prazo de 30 dias e a preservação de outras contas, em `backend/tests/Feature/Console/ContaCommandsTest.php`

### Implementation for User Story 1

- [ ] T034 [US1] Criar tabela e model de redefinições em `backend/database/migrations/2026_12_30_000004_create_redefinicoes_senha_table.php` e `backend/app/Repositories/Models/RedefinicaoDeSenha.php`, conforme `data-model.md` `redefinicoes_senha.administrador_id`, `redefinicoes_senha.conta_id` e `redefinicoes_senha.ocorrida_em`
- [ ] T035 [P] [US1] Criar entidade `Conta`, enums `Papel`, `SituacaoDaConta` e `Tema`, exceções e DTOs em `backend/app/Domain/Conta/`, aplicando `data-model.md` `usuarios.nome_usuario`, `usuarios.senha`, `usuarios.papel` e `usuarios.tema`
- [ ] T036 [US1] Criar as interfaces dos repositórios e dos serviços de conta, acesso, redefinição e exclusão em `backend/app/Domain/Conta/` (depende de T035)
- [ ] T037 [P] [US1] Implementar `ContaRepository`, `AcessoRepository` e `RedefinicaoDeSenhaRepository` em `backend/app/Repositories/` (depende de T034, T036)
- [ ] T038 [P] [US1] Implementar `AcessoService` em `backend/app/Domain/Conta/AcessoService.php`, com verificação de hash fictícia e `data-model.md` `usuarios.tentativas_login`, `usuarios.bloqueado_ate` e `usuarios.senha_temporaria_usada_em` (depende de T036)
- [ ] T039 [P] [US1] Implementar `ContaService` em `backend/app/Domain/Conta/ContaService.php` (depende de T036)
- [ ] T040 [P] [US1] Implementar `RedefinicaoDeSenhaService` em `backend/app/Domain/Conta/RedefinicaoDeSenhaService.php`, conforme `data-model.md` `usuarios.senha_temporaria_expira_em` (depende de T036)
- [ ] T041 [P] [US1] Implementar `ExclusaoDeContaService` em `backend/app/Domain/Conta/ExclusaoDeContaService.php`, com pedido, desistência e exclusão definitiva em transação por conta, conforme `data-model.md` `usuarios.exclusao_pedida_em` (depende de T036)
- [ ] T042 [US1] Registrar os vínculos da história em `backend/app/Providers/DominioServiceProvider.php` (depende de T037, T038, T039, T040, T041)
- [ ] T043 [US1] Criar `AutenticarAcesso`, `ExigirSituacaoDaConta` e `ExigirAdministrador` em `backend/app/Http/Middleware/` (depende de T042)
- [ ] T044 [US1] Criar `AcessoController`, `ContaController`, `SenhaController`, `ExclusaoDeContaController` e `AdminContaController` em `backend/app/Http/Controllers/`, com as validações em `backend/app/Http/Requests/` (depende de T043)
- [ ] T045 [US1] Declarar as rotas da história em `backend/routes/api.php` (depende de T044)
- [ ] T046 [US1] Criar `TornarAdministrador`, `RedefinirSenha` e `ExcluirContasVencidas` em `backend/app/Console/Commands/` e agendar a exclusão em `backend/routes/console.php` (depende de T042)
- [ ] T047 [US1] Adicionar o serviço `agendador` com `php artisan schedule:work` em `compose.yaml`, iniciado após a API ficar saudável (depende de T046)
- [ ] T048 [US1] Criar o estado da conta em `frontend/src/estado/conta.js` e a proteção de rotas por situação e papel em `frontend/src/router/index.js`
- [ ] T049 [P] [US1] Criar `EntrarTela.vue` (com "Esqueci minha senha"), `CadastroTela.vue` (com o aviso de nome público) e `NovaSenhaTela.vue` em `frontend/src/telas/` (depende de T048)
- [ ] T050 [P] [US1] Criar `ContaTela.vue`, `ExclusaoTela.vue` e `AdminTela.vue` em `frontend/src/telas/` (depende de T048)
- [ ] T051 [US1] Criar `InicioTela.vue` com as boas-vindas em `frontend/src/telas/InicioTela.vue` e ligar as telas da história em `frontend/src/router/index.js` (depende de T049, T050)

**Checkpoint**: passos 1, 9 e 10 do roteiro de `quickstart.md` funcionam; o leaderboard do passo 10 só é
verificado na US6.

---

## Phase 4: User Story 2 - Estudar com tempo definido e fazer um neurônio crescer (Priority: P1) 🎯 MVP

**Goal**: matérias, sessões cronometradas, recompensa única e grid de neurônios.

**Independent Test**: criar uma matéria, concluir uma sessão e conferir XP, moeda e neurônio no grid.

### Tests for User Story 2 ⚠️

- [ ] T052 [P] [US2] Testar criar, renomear e arquivar matéria em `backend/tests/Unit/Domain/Materia/MateriaServiceTest.php`
- [ ] T053 [P] [US2] Testar início, sessão única, conclusão no instante exato, cancelamento e recusa após o fim em `backend/tests/Unit/Domain/Sessao/SessaoServiceTest.php`
- [ ] T054 [P] [US2] Testar os repositórios de matéria e sessão, os índices únicos e a recompensa única com conclusões repetidas e em duas conexões simultâneas (ver Convenções) em `backend/tests/Feature/Repositories/MateriaRepositoryTest.php` e `backend/tests/Feature/Repositories/SessaoRepositoryTest.php`
- [ ] T055 [P] [US2] Testar `/materias`, `/materias/{id}` e `/materias/{id}/arquivamento`, incluindo 404 para matéria de outro usuário, em `backend/tests/Feature/Api/MateriaTest.php`
- [ ] T056 [P] [US2] Testar `/sessoes`, `/sessoes/atual`, `/sessoes/{id}/cancelamento` e `/neuronios` em `backend/tests/Feature/Api/SessaoTest.php` e `backend/tests/Feature/Api/NeuronioTest.php`

### Implementation for User Story 2

- [ ] T057 [US2] Criar tabela e model de matérias em `backend/database/migrations/2026_12_30_000005_create_materias_table.php` e `backend/app/Repositories/Models/Materia.php`, conforme `data-model.md` `materias.usuario_id`, `materias.nome`, `materias.cor`, `materias.arquivada_em` e `materias.nome_ativo`
- [ ] T058 [US2] Criar tabela e model de sessões em `backend/database/migrations/2026_12_30_000006_create_sessoes_de_estudo_table.php` e `backend/app/Repositories/Models/SessaoDeEstudo.php`, conforme `data-model.md` `sessoes_de_estudo.usuario_id`, `sessoes_de_estudo.materia_id`, `sessoes_de_estudo.duracao_minutos`, `sessoes_de_estudo.xp`, `sessoes_de_estudo.iniciada_em`, `sessoes_de_estudo.termina_em`, `sessoes_de_estudo.situacao`, `sessoes_de_estudo.cancelada_em` e `sessoes_de_estudo.usuario_em_andamento` (depende de T057)
- [ ] T059 [US2] Criar tabela e model de moedas em `backend/database/migrations/2026_12_30_000007_create_movimentacoes_moedas_table.php` e `backend/app/Repositories/Models/MovimentacaoDeMoedas.php`, conforme `data-model.md` `movimentacoes_moedas.usuario_id`, `movimentacoes_moedas.quantidade`, `movimentacoes_moedas.sessao_id`, `movimentacoes_moedas.skin_id` e `movimentacoes_moedas.ocorrida_em` (depende de T058)
- [ ] T060 [P] [US2] Criar entidade, enum `Cor`, DTOs, exceções, interfaces e `MateriaService` em `backend/app/Domain/Materia/`, aplicando `data-model.md` `materias.nome` e `materias.cor`
- [ ] T061 [P] [US2] Criar entidade, enum de situação, DTOs, exceções, interfaces e `SessaoService` (iniciar, cancelar, concluir vencidas, atual e neurônios) em `backend/app/Domain/Sessao/`, decidindo XP e moeda e abrindo a transação, com a trava do usuário antes da trava da sessão
- [ ] T062 [P] [US2] Implementar `MateriaRepository` em `backend/app/Repositories/MateriaRepository.php` (depende de T057, T060)
- [ ] T063 [P] [US2] Implementar `SessaoRepository`, com as travas e a gravação dos valores decididos pelo domínio em `data-model.md` `usuarios.xp_total`, `usuarios.xp_atingido_em` e `usuarios.saldo_moedas`, em `backend/app/Repositories/SessaoRepository.php` (depende de T059, T061)
- [ ] T064 [US2] Incluir moedas, sessões e matérias na exclusão definitiva, e o encerramento da sessão no pedido de exclusão, em `backend/app/Domain/Conta/ExclusaoDeContaService.php` e `backend/app/Repositories/ContaRepository.php`, com casos em `backend/tests/Feature/Console/ContaCommandsTest.php` (depende de T062, T063)
- [ ] T065 [US2] Registrar os vínculos em `backend/app/Providers/DominioServiceProvider.php`; criar o middleware `ConcluirSessaoVencida` em `backend/app/Http/Middleware/`, `MateriaController`, `ArquivamentoDeMateriaController`, `SessaoController`, `CancelamentoDeSessaoController` e `NeuronioController` em `backend/app/Http/Controllers/` e as validações em `backend/app/Http/Requests/` (depende de T062, T063)
- [ ] T066 [US2] Declarar as rotas da história em `backend/routes/api.php` e completar `total_neuronios` de `/conta` em `backend/app/Domain/Conta/ContaService.php` (depende de T065)
- [ ] T067 [P] [US2] Criar o neurônio em SVG, com 5 estágios, 4 tamanhos, descrição acessível e a skin Clássica, em `frontend/src/componentes/NeuronioSvg.vue` e `frontend/src/componentes/skins.js`
- [ ] T068 [P] [US2] Criar o estado da sessão, com relógio monotônico, consulta ao zerar e ao voltar à página e repetição a cada 2 segundos, em `frontend/src/estado/sessao.js`
- [ ] T069 [P] [US2] Criar `MateriasTela.vue` com confirmação ao arquivar em `frontend/src/telas/MateriasTela.vue`
- [ ] T070 [US2] Criar `SessaoTela.vue` com cronômetro, XP previsto, neurônio, cancelamento e recompensa em `frontend/src/telas/SessaoTela.vue` (depende de T067, T068)
- [ ] T071 [US2] Completar `InicioTela.vue` com XP, moedas, total, formulário de início e `frontend/src/componentes/GridDeNeuronios.vue`, carregado em partes, e ligar as rotas em `frontend/src/router/index.js` (depende de T070, T069)

**Checkpoint**: passos 2 e 3 do roteiro funcionam, inclusive com a página fechada. Primeira versão
utilizável.

---

## Phase 5: User Story 3 - Organizar os estudos no calendário (Priority: P2)

**Goal**: planejar, mover e iniciar estudos por um calendário mensal.

**Independent Test**: planejar para hoje, mover e devolver, iniciar por ele e vê-lo concluído.

### Tests for User Story 3 ⚠️

- [ ] T072 [P] [US3] Testar datas permitidas, situações derivadas, bloqueio de alteração e início só no dia em `backend/tests/Unit/Domain/Calendario/EstudoPlanejadoServiceTest.php`
- [ ] T073 [P] [US3] Testar o repositório, por mês e por usuário, em `backend/tests/Feature/Repositories/EstudoPlanejadoRepositoryTest.php`
- [ ] T074 [P] [US3] Testar `/estudos-planejados`, `/estudos-planejados/{id}` e o início de sessão por plano, incluindo cancelamento e virada da meia-noite, em `backend/tests/Feature/Api/EstudoPlanejadoTest.php`

### Implementation for User Story 3

- [ ] T075 [US3] Criar tabela e model de estudos planejados e adicionar o vínculo às sessões em `backend/database/migrations/2026_12_30_000008_create_estudos_planejados_table.php` e `backend/app/Repositories/Models/EstudoPlanejado.php`, conforme `data-model.md` `estudos_planejados.usuario_id`, `estudos_planejados.materia_id`, `estudos_planejados.dia`, `estudos_planejados.duracao_minutos`, `estudos_planejados.concluido_em` e `sessoes_de_estudo.estudo_planejado_id`
- [ ] T076 [P] [US3] Criar entidade, enum de situação, DTOs, exceções, interfaces e `EstudoPlanejadoService` em `backend/app/Domain/Calendario/`, aplicando `data-model.md` `estudos_planejados.dia`
- [ ] T077 [US3] Implementar `EstudoPlanejadoRepository` em `backend/app/Repositories/EstudoPlanejadoRepository.php` (depende de T075, T076)
- [ ] T078 [US3] Ligar planos às sessões: iniciar por plano e concluí-lo na mesma transação da recompensa, com as regras em `backend/app/Domain/Sessao/SessaoService.php` e só a gravação do vínculo em `backend/app/Repositories/SessaoRepository.php` (depende de T077)
- [ ] T079 [US3] Excluir e contar os estudos pendentes ao arquivar matéria em `backend/app/Domain/Materia/MateriaService.php` e incluir os planos na exclusão definitiva em `backend/app/Repositories/ContaRepository.php`, com casos em `backend/tests/Feature/Api/MateriaTest.php` e `backend/tests/Feature/Console/ContaCommandsTest.php` (depende de T077)
- [ ] T080 [US3] Registrar os vínculos em `backend/app/Providers/DominioServiceProvider.php`, criar `EstudoPlanejadoController` em `backend/app/Http/Controllers/` com validações em `backend/app/Http/Requests/` e declarar as rotas em `backend/routes/api.php` (depende de T078, T079)
- [ ] T081 [P] [US3] Criar o calendário mensal, com navegação por teclado e arraste por eventos de ponteiro, em `frontend/src/componentes/CalendarioMensal.vue`
- [ ] T082 [P] [US3] Criar o formulário de criar, editar e mover em `frontend/src/componentes/FormularioDeEstudo.vue`
- [ ] T083 [US3] Criar `CalendarioTela.vue`, com excluir e iniciar, em `frontend/src/telas/CalendarioTela.vue` e ligar a rota em `frontend/src/router/index.js` (depende de T080, T081, T082)

**Checkpoint**: passo 4 do roteiro funciona, inclusive em tela sensível ao toque.

---

## Phase 6: User Story 4 - Consultar o histórico (Priority: P2)

**Goal**: totais e sessões concluídas, com filtros por período e matéria.

**Independent Test**: concluir sessões de matérias e durações diferentes e conferir totais, filtros e
lista.

### Tests for User Story 4 ⚠️

- [ ] T084 [P] [US4] Testar a conversão do período em dias de Brasília e o período invertido em `backend/tests/Unit/Domain/Historico/HistoricoServiceTest.php`
- [ ] T085 [P] [US4] Testar `/historico` e seu repositório, com totais, filtros, paginação e ausência de sessões canceladas em `backend/tests/Feature/Repositories/HistoricoRepositoryTest.php` e `backend/tests/Feature/Api/HistoricoTest.php`

### Implementation for User Story 4

- [ ] T086 [US4] Criar DTOs, interfaces e `HistoricoService` em `backend/app/Domain/Historico/`
- [ ] T087 [US4] Implementar `HistoricoRepository` em `backend/app/Repositories/HistoricoRepository.php` (depende de T086)
- [ ] T088 [US4] Registrar os vínculos em `backend/app/Providers/DominioServiceProvider.php`, criar `HistoricoController` em `backend/app/Http/Controllers/` com validação em `backend/app/Http/Requests/` e declarar a rota em `backend/routes/api.php` (depende de T087)
- [ ] T089 [US4] Criar `HistoricoTela.vue`, com matérias arquivadas identificadas, em `frontend/src/telas/HistoricoTela.vue` e ligar a rota em `frontend/src/router/index.js` (depende de T088)

**Checkpoint**: passo 5 do roteiro funciona.

---

## Phase 7: User Story 5 - Usar moedas para comprar skins (Priority: P3)

**Goal**: loja com compra única e skin ativa em todo o grid.

**Independent Test**: juntar saldo, comprar uma skin, ativá-la e vê-la no grid.

### Tests for User Story 5 ⚠️

- [ ] T090 [P] [US5] Testar saldo insuficiente, compra repetida, skin padrão e ativação de skin não adquirida em `backend/tests/Unit/Domain/Loja/LojaServiceTest.php`
- [ ] T091 [P] [US5] Testar compras em duas conexões simultâneas (ver Convenções) e a igualdade entre saldo e extrato em `backend/tests/Feature/Repositories/LojaRepositoryTest.php`
- [ ] T092 [P] [US5] Testar `/loja`, `/loja/{skin}/compra` e `/conta/skin` em `backend/tests/Feature/Api/LojaTest.php`

### Implementation for User Story 5

- [ ] T093 [US5] Criar tabela e model de skins adquiridas em `backend/database/migrations/2026_12_30_000009_create_skins_adquiridas_table.php` e `backend/app/Repositories/Models/SkinAdquirida.php`, conforme `data-model.md` `skins_adquiridas.usuario_id`, `skins_adquiridas.skin_id` e `skins_adquiridas.adquirida_em`
- [ ] T094 [P] [US5] Criar entidade `Skin`, DTOs, exceções, interfaces e `LojaService` em `backend/app/Domain/Loja/`, que confere saldo e posse, decide o débito e abre a transação com a trava do usuário
- [ ] T095 [US5] Implementar `LojaRepository`, com a trava e a gravação do débito, do extrato e da aquisição decididos pelo domínio, em `backend/app/Repositories/LojaRepository.php` (depende de T093, T094)
- [ ] T096 [US5] Incluir as skins adquiridas na exclusão definitiva em `backend/app/Repositories/ContaRepository.php`, com caso em `backend/tests/Feature/Console/ContaCommandsTest.php` (depende de T095)
- [ ] T097 [US5] Registrar os vínculos em `backend/app/Providers/DominioServiceProvider.php`, criar `LojaController`, `CompraDeSkinController` e `SkinAtivaController` em `backend/app/Http/Controllers/` com validação em `backend/app/Http/Requests/` e declarar as rotas em `backend/routes/api.php` (depende de T095)
- [ ] T098 [P] [US5] Desenhar as skins Floresta, Oceano, Aurora, Galáxia e Dourada, com contorno de contraste mínimo de 3:1 nos dois temas, em `frontend/src/componentes/skins.js`
- [ ] T099 [US5] Criar `LojaTela.vue`, com confirmação de compra e ativação, em `frontend/src/telas/LojaTela.vue` e ligar a rota em `frontend/src/router/index.js` (depende de T097, T098)

**Checkpoint**: passo 6 do roteiro funciona e o XP não muda com a compra.

---

## Phase 8: User Story 6 - Comparar-se no leaderboard (Priority: P3)

**Goal**: 10 primeiros por XP e a posição de quem consulta.

**Independent Test**: criar contas com XP diferentes e conferir ordem, empate e posição própria.

### Tests for User Story 6 ⚠️

- [ ] T100 [P] [US6] Testar que as sessões vencidas de todos são concluídas antes da consulta e que quem não tem XP fica sem posição em `backend/tests/Unit/Domain/Ranking/RankingServiceTest.php`
- [ ] T101 [P] [US6] Testar `/leaderboard` e seu repositório, com ordem, empate, posição fora dos 10, contas sem XP ou em exclusão e campos expostos em `backend/tests/Feature/Repositories/RankingRepositoryTest.php` e `backend/tests/Feature/Api/LeaderboardTest.php`

### Implementation for User Story 6

- [ ] T102 [US6] Criar DTOs, interfaces e `RankingService` em `backend/app/Domain/Ranking/`
- [ ] T103 [US6] Implementar `RankingRepository` em `backend/app/Repositories/RankingRepository.php`, com a ordem de `data-model.md` `usuarios.xp_total` e `usuarios.xp_atingido_em` (depende de T102)
- [ ] T104 [US6] Registrar os vínculos em `backend/app/Providers/DominioServiceProvider.php`, criar `LeaderboardController` em `backend/app/Http/Controllers/` e declarar a rota em `backend/routes/api.php` (depende de T103)
- [ ] T105 [US6] Criar `LeaderboardTela.vue` em `frontend/src/telas/LeaderboardTela.vue` e ligar a rota em `frontend/src/router/index.js` (depende de T104)

**Checkpoint**: passo 7 do roteiro funciona, e a conta em exclusão do passo 10 some do leaderboard.

---

## Phase 9: User Story 7 - Usar uma interface confortável em modo claro ou escuro (Priority: P3)

**Goal**: preferência de tema salva na conta. A paleta e a troca local já vêm da Phase 2.

**Independent Test**: trocar o tema, sair e entrar em outro navegador e encontrar a mesma escolha.

### Tests for User Story 7 ⚠️

- [ ] T106 [US7] Testar `/conta/tema`, valor inválido e o tema devolvido no login em `backend/tests/Unit/Domain/Conta/ContaServiceTest.php` e `backend/tests/Feature/Api/ContaTest.php`

### Implementation for User Story 7

- [ ] T107 [US7] Salvar a preferência em `backend/app/Domain/Conta/ContaService.php` e `backend/app/Repositories/ContaRepository.php`, criar `TemaController` em `backend/app/Http/Controllers/` com validação em `backend/app/Http/Requests/`, conforme `data-model.md` `usuarios.tema`, e declarar a rota em `backend/routes/api.php` (depende de T106)
- [ ] T108 [US7] Aplicar a precedência entre conta, aparelho e padrão e salvar a troca na conta ativa em `frontend/src/estado/tema.js` e `frontend/src/estado/conta.js` (depende de T107)

**Checkpoint**: passo 8 do roteiro funciona.

---

## Phase 10: Polish & Cross-Cutting Concerns

**Purpose**: conferência final entre histórias

- [ ] T109 [P] Atualizar `README.md` com `JWT_SECRET`, o `--build` necessário após mudanças em `docker/php/`, o serviço `agendador` e os comandos de administrador
- [ ] T110 Conferir com `EXPLAIN` e um volume de 500 contas de teste no banco `gerenciador_estudo_test` se as consultas de `backend/app/Repositories/` usam os índices de `data-model.md`; corrigir as que não usarem
- [ ] T111 Formatar com Pint e revisar camadas, interfaces, DTOs e código morto em `backend/app/` conforme `.specify/memory/constitution.md`
- [ ] T112 Revisar contraste, teclado, leitor de tela, movimento reduzido e larguras de celular em todas as telas de `frontend/src/telas/` nos dois temas
- [ ] T113 Executar as suítes, o build e o roteiro completo de `specs/001-gerenciador-estudo/quickstart.md` e registrar no mesmo arquivo o que não pôde ser comprovado (SC-001, SC-002, SC-007, SC-008 e SC-010) (depende de T109, T110, T111, T112)

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)** → **Foundational (Phase 2)** → histórias → **Polish (Phase 10)**

### User Story Dependencies

```text
Foundational → US1 → US2 → US3
                 │     ├──→ US4
                 │     ├──→ US5
                 │     └──→ US6
                 └────────→ US7
```

- **US1**: só depende da fundação.
- **US2**: precisa de uma conta autenticada (US1).
- **US3, US4, US5 e US6**: precisam de sessões (US2) e são independentes entre si.
- **US7**: precisa apenas da conta (US1).

### Within Each User Story

- Testes primeiro, falhando; depois migration e domínio, repositório, controller e rota e, por fim, tela.
- As dependências entre tarefas estão indicadas na própria descrição.

### Parallel Opportunities

- Tarefas [P] vizinhas podem ser feitas ao mesmo tempo.
- Com a API definida em `contracts/api.yaml`, os componentes do frontend podem avançar junto com o
  backend da mesma história.
- Depois da US2, histórias diferentes podem avançar em paralelo, mas `DominioServiceProvider.php`,
  `routes/api.php`, `router/index.js` e `ContaRepository.php` são compartilhados e exigem integração em
  sequência.

---

## Parallel Examples

```text
US1: T026 a T033 (testes); depois T037 a T041 (repositórios e serviços); depois T049 e T050
US2: T052 a T056 (testes); depois T060 e T061; depois T062 e T063; T067 a T069 (frontend)
US3: T072 a T074 (testes); depois T081 e T082 (componentes)
US4: T084 e T085 (testes)
US5: T090 a T092 (testes); depois T094 e T098
US6: T100 e T101 (testes)
US7: sem paralelismo; as tarefas são sequenciais
```

---

## Implementation Strategy

### MVP First (User Stories 1 e 2)

1. Concluir as Phases 1 e 2.
2. Concluir a US1 e validar o acesso.
3. Concluir a US2 e **parar para validar**: a US1 sozinha só permite entrar; o valor da plataforma
   começa com a sessão de estudo.

### Incremental Delivery

1. US3 e US4: rotina e acompanhamento.
2. US5, US6 e US7: loja, leaderboard e tema salvo na conta.
3. Phase 10 antes de considerar a feature concluída.

---

## Notes

- Parar em qualquer checkpoint para validar a história de forma independente.
- Commits dependem de o projeto virar um repositório git, o que ainda não aconteceu.
- Desvios da constituição devem ser registrados em `plan.md` antes de serem implementados.
