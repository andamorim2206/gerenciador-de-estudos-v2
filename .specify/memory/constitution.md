<!--
Sync Impact Report (temporário: remover antes do commit)
- Versão: 1.0.0 → 1.1.0 (MINOR: definição do banco de dados)
- Motivo: o responsável pelo projeto definiu MySQL como banco de dados
- Impacto no código existente: nenhum (ainda não há código)
- Princípios modificados (sem renomear):
  VI. Testes Unitários e de Integração: testes de integração passam a exigir MySQL
- Seções modificadas: Stack e Restrições Técnicas (banco de dados, migrations e versões)
- Seções adicionadas: nenhuma
- Seções removidas: nenhuma
- TODOs pendentes: nenhum
-->

# Gerenciador de Estudo Constitution

## Core Principles

### I. Arquitetura DDD em Camadas

O backend MUST ser organizado em três camadas, cada uma com responsabilidade única:

- **Controller**: recebe a requisição HTTP, valida o formato da entrada, monta o DTO, chama o
  domínio e devolve a resposta. MUST NOT conter regra de negócio nem acessar banco de dados,
  Eloquent ou repositórios.
- **Domain**: contém entidades, objetos de valor, serviços e todas as regras de negócio. MUST ser
  PHP puro: MUST NOT importar classes do Laravel, do Eloquent, de HTTP ou das outras camadas.
- **Repository**: implementa a persistência e converte entre models Eloquent e objetos do domínio.
  MUST NOT conter regra de negócio nem expor models Eloquent ou query builders para fora da camada.

Os nomes no código MUST refletir os termos do domínio de estudo usados nas especificações.

**Justificativa**: regras de negócio isoladas do framework podem ser testadas e alteradas sem
depender de HTTP ou banco de dados.

### II. Conexão por Interfaces

- Controllers MUST depender das interfaces dos serviços de domínio, nunca das implementações.
- Serviços de domínio MUST depender das interfaces dos repositórios, nunca das implementações.
- As interfaces de serviços e de repositórios MUST pertencer à camada Domain; as dependências de
  código apontam sempre para o domínio.
- Dependências MUST ser recebidas pelo construtor. Os vínculos entre interface e implementação MUST
  ser registrados em Service Providers do Laravel.
- Controller, Domain e Repository MUST NOT usar facades, `app()` ou `resolve()` para obter
  colaboradores entre camadas.
- Entidades, objetos de valor e DTOs MUST NOT ter interfaces criadas apenas por formalidade.

**Justificativa**: contratos explícitos mantêm as camadas desacopladas e substituíveis em testes.

### III. DTOs Obrigatórios nas Fronteiras

- Dados estruturados trocados entre Controller e Domain MUST trafegar em DTOs, na entrada e na saída.
- Arrays associativos, objetos `Request` e models Eloquent MUST NOT atravessar fronteiras de camada.
- Repositórios MUST receber e devolver entidades do domínio ou DTOs. Identificadores e outros
  valores escalares isolados MAY ser passados diretamente.
- DTOs MUST ser classes PHP nativas, imutáveis (`readonly`), com propriedades tipadas e sem regra
  de negócio. Pacotes externos de DTO MUST NOT ser usados.

**Justificativa**: contratos tipados tornam explícito o que cada camada recebe e devolve.

### IV. Mínimo de Dependências

- Recursos nativos do PHP, do Laravel e do Vue.js MUST ser a primeira opção.
- Um novo pacote Composer ou npm só MAY ser adicionado quando o plano da feature registrar o
  problema resolvido, por que o recurso nativo não basta e o custo de manutenção.
- Pacotes MUST NOT ser adicionados por conveniência ou para uso futuro.
- Pacotes sem uso MUST ser removidos na mesma mudança que elimina seu último uso.
- Cada classe MUST receber apenas os colaboradores que efetivamente utiliza.

**Justificativa**: menos dependências reduzem acoplamento, superfície de ataque e custo de
atualização.

### V. Clean Code

- Nomes MUST revelar intenção; abreviações obscuras MUST NOT ser usadas.
- Classes e métodos MUST ter uma única responsabilidade.
- Código duplicado, código morto e código comentado MUST NOT ser integrado.
- Parâmetros, retornos e propriedades MUST ter tipos declarados no PHP.
- Erros de negócio MUST ser representados por exceções de domínio e convertidos em respostas HTTP
  fora do domínio. Exceções MUST NOT ser silenciadas.
- Comentários MUST explicar o motivo de uma decisão, não repetir o que o código faz.
- Abstrações MUST atender a uma necessidade atual ou a uma exigência desta constituição.

**Justificativa**: código legível e simples reduz o custo e o risco de cada mudança.

### VI. Testes Unitários e de Integração

- PHPUnit MUST ser o framework de testes do backend.
- Toda regra de negócio MUST ter testes unitários, executados sem banco de dados, rede ou
  inicialização do Laravel, com as interfaces de repositório substituídas por dublês.
- Toda implementação de repositório MUST ter testes de integração contra um banco MySQL
  dedicado a testes. SQLite ou outro banco MUST NOT substituí-lo.
- Todo endpoint MUST ter testes de integração que percorram as três camadas, cobrindo sucesso,
  falha de validação quando houver entrada e acesso não autenticado quando for protegido.
- Toda correção de defeito MUST incluir um teste que reproduza o problema.
- Testes MUST ser independentes entre si e da ordem de execução.

**Justificativa**: testes unitários verificam as regras; testes de integração verificam que as
camadas funcionam conectadas.

### VII. Autenticação JWT

- A API MUST autenticar usuários por JWT. Todo endpoint MUST exigir token válido, exceto os
  declarados públicos na especificação, como login e cadastro.
- Assinatura, algoritmo esperado e expiração MUST ser verificados em toda requisição protegida.
- Tokens MUST ter expiração e MUST NOT conter senhas ou dados sensíveis.
- A chave de assinatura MUST vir de variável de ambiente e MUST NOT ser versionada.
- Senhas MUST ser armazenadas com o hashing nativo do Laravel.
- A criptografia do JWT MUST NOT ser implementada manualmente: uma biblioteca mantida e consolidada
  MUST ser usada, com a escolha registrada conforme o Princípio IV.
- O domínio MUST NOT conhecer detalhes do JWT; emissão e validação ficam atrás de uma interface.

**Justificativa**: falhas de autenticação expõem dados dos usuários; as regras precisam ser uniformes
em toda a API.

## Stack e Restrições Técnicas

- **Backend**: PHP com Laravel, expondo uma API HTTP em JSON.
- **Frontend**: Vue.js, consumindo exclusivamente a API. Regras de negócio MUST ser garantidas pelo
  backend, mesmo quando a interface também as valida.
- **Banco de dados**: MySQL, acessado exclusivamente pela camada Repository. Toda alteração de
  esquema MUST ser feita por migrations do Laravel versionadas.
- **Autenticação**: JWT, conforme o Princípio VII.
- **Testes de backend**: PHPUnit, conforme o Princípio VI.
- As versões de PHP, Laravel, Vue.js e MySQL MUST ter suporte ativo e ser fixadas no plano técnico;
  as dependências Composer e npm MUST também ser fixadas nos arquivos de lock.
- Implementações de infraestrutura, como a emissão de JWT, MUST ficar fora do domínio e seguir a
  mesma regra de interfaces do Princípio II.
- Segredos MUST ficar em variáveis de ambiente; `.env` MUST NOT ser versionado.

## Fluxo de Desenvolvimento e Portões de Qualidade

1. Cada feature MUST seguir a ordem: especificação, plano, tarefas e implementação.
2. O plano MUST verificar a conformidade com cada princípio antes de iniciar a implementação.
3. As tarefas MUST incluir os testes unitários e de integração exigidos pelo Princípio VI.
4. Uma mudança só MAY ser integrada quando:
   - todos os testes passarem;
   - as fronteiras entre camadas, interfaces e DTOs forem respeitadas;
   - toda nova dependência tiver justificativa registrada;
   - nenhum segredo estiver presente no código.

## Governance

Esta constituição prevalece sobre as demais práticas do projeto.

- **Emendas**: toda alteração MUST registrar o motivo e o impacto no código existente, ser aprovada
  pelo responsável pelo projeto e incluir plano de migração quando houver incompatibilidade.
- **Versionamento**: MAJOR para remoção ou redefinição incompatível de princípios; MINOR para novos
  princípios ou ampliação relevante; PATCH para esclarecimentos sem mudança de significado.
- **Conformidade**: todo plano e toda revisão de código MUST verificar o cumprimento dos princípios.
- **Exceções**: qualquer violação MUST ser registrada no plano da feature com a justificativa e a
  alternativa mais simples que foi rejeitada. Violações sem registro MUST ser corrigidas antes da
  integração.

**Version**: 1.1.0 | **Ratified**: 2026-12-29 | **Last Amended**: 2026-12-29
