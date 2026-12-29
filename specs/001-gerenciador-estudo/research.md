# Research: Gerenciador de Estudo Gamificado

Nenhum item ficou como NEEDS CLARIFICATION. Versões conferidas em 2026-12-29 nos arquivos de lock do
projeto, no Packagist e no npm.

## 1. Biblioteca de JWT

- **Decision**: `firebase/php-jwt` ^7.3, com HS256 e segredo próprio em `JWT_SECRET` (mínimo de 32
  bytes aleatórios). O algoritmo aceito é fixado na verificação.
- **Rationale**: o Laravel não emite JWT, e a constituição proíbe criptografia manual. A versão 7.3.1
  exige apenas PHP 8. Custo de manutenção: um pacote sem dependências transitivas, isolado em uma
  classe.
- **Alternatives considered**: pacotes completos de autenticação JWT para Laravel (trazem guardas e
  models para o centro da aplicação); Sanctum (não usa JWT).

## 2. Transporte do token

- **Decision**: JWT de 12 horas em cookie `HttpOnly`, `SameSite=Strict`, `Path=/api` e `Secure` em
  produção. API e frontend ficam na mesma origem; em desenvolvimento, o proxy do Vite já faz isso.
- **Rationale**: scripts da página não leem o token, e outros sites não conseguem enviá-lo. 12 horas
  cobrem um dia de estudo sem token de renovação.
- **Alternatives considered**: `localStorage` (exposto a scripts injetados); token de renovação (mais
  um fluxo sem necessidade atual).

## 3. Acesso por aparelho

- **Decision**: tabela `acessos`; o JWT leva o identificador do acesso em `jti`. Toda requisição
  protegida confere se o acesso existe e não expirou.
- **Rationale**: permite sair de um aparelho, encerrar os outros na troca de senha e encerrar todos na
  redefinição ou exclusão. Custa uma consulta por chave primária.
- **Alternatives considered**: versão de token na conta (só encerra todos); lista de tokens revogados
  (não sabe quais acessos existem).

## 4. Conclusão das sessões

- **Decision**: gravar `termina_em` no início. Uma sessão vencida é concluída por um middleware antes
  de qualquer rota de estudante; o leaderboard conclui antes todas as vencidas, em lotes. A data de
  conclusão é sempre `termina_em`.
- **Rationale**: o resultado independe da página aberta e do relógio do aparelho, e quem consulta
  sempre vê dados atualizados. O agendador atende a exclusão diária; usá-lo a cada minuto atrasaria a
  recompensa além dos 5 s de SC-006.
- **Alternatives considered**: tarefa a cada minuto (atraso); fila com espera (exige um processo só
  para isso); confirmação pelo navegador (manipulável).

## 5. Recompensa única e concorrência

- **Decision**: toda operação que muda saldo, XP ou sessão abre uma transação e trava primeiro a linha
  do usuário. Índices únicos garantem uma sessão ativa por usuário, um ganho por sessão e uma compra
  por skin.
- **Rationale**: a ordem fixa das travas evita impasses, e o banco barra duplicidades mesmo se houver
  falha no código.
- **Alternatives considered**: só conferir antes de gravar (falha com requisições simultâneas); travas
  em cache (mais um componente crítico).

## 6. Bloqueio de login

- **Decision**: contador e prazo de bloqueio na própria conta, com zeramento no login correto e na
  redefinição. Conta inexistente recebe a mesma mensagem e passa por uma verificação de hash fictícia.
- **Rationale**: FR-007 pede tentativas consecutivas por conta e desbloqueio pelo administrador.
- **Alternatives considered**: limitador do Laravel por janela de tempo (não conta tentativas
  consecutivas).
- **Limitação aceita**: alguém pode bloquear por 15 minutos o login de um nome conhecido; acessos já
  abertos continuam funcionando.

## 7. Senha temporária

- **Decision**: gerada com o gerador criptográfico do PHP, guardada apenas como hash, com validade e
  marca de uso. O login a consome e abre um acesso que só permite definir a nova senha ou sair.
- **Rationale**: cumpre validade de 24 horas e acesso único sem guardar o valor.
- **Alternatives considered**: link de redefinição (não há canal de envio).

## 8. Exclusão de conta

- **Decision**: comando diário no agendador do Laravel, executado em um serviço `agendador` do Docker
  Compose. Terminados os 30 dias, o login é recusado mesmo antes de a tarefa rodar.
- **Rationale**: a exclusão precisa ocorrer sem ação de ninguém e em até 24 horas.
- **Alternatives considered**: apagar na próxima consulta (pode nunca acontecer); eventos do MySQL
  (regra de negócio fora do domínio).
- **Observação**: o serviço só inicia depois de a API estar saudável, pois as duas usam o mesmo script
  de entrada, que instala dependências e aplica migrations.

## 9. Datas

- **Decision**: instantes em UTC; `dia` do planejamento como data pura. O domínio converte para
  `America/Sao_Paulo` por meio de um objeto de valor e recebe o relógio por interface.
- **Rationale**: torna a virada do dia testável e independente do servidor.
- **Alternatives considered**: gravar no horário local (ambíguo se as regras de fuso mudarem).

## 10. Neurônios e skins

- **Decision**: o neurônio é uma sessão concluída, sem tabela própria. As artes são um componente SVG
  com 5 estágios e 4 tamanhos; cada skin é um conjunto de cores e detalhes identificado por uma chave.
- **Rationale**: evita dados duplicados, e o SVG se adapta aos temas sem arquivos extras.
- **Alternatives considered**: tabela de neurônios (repete a sessão); imagens prontas por estágio, skin
  e tema (muitas variações).

## 11. Rotas do frontend

- **Decision**: `vue-router` ^5.7.
- **Rationale**: há cerca de 10 telas, com endereço próprio, botão voltar e proteção por situação da
  conta; o Vue não tem roteador nativo. Custo de manutenção: pacote oficial do Vue, mas a versão 5 traz
  7 dependências diretas, usadas sobretudo na etapa de desenvolvimento.
- **Alternatives considered**: roteador próprio sobre a History API (sem pacote, porém com código e
  casos de borda para manter).

## 12. O que fica sem pacote

- **Decision**: calendário em grade CSS com `Intl` e eventos de ponteiro; estado com `reactive`;
  requisições com `fetch`; estilos em CSS com variáveis.
- **Rationale**: o escopo é um calendário mensal simples e pouco estado compartilhado. Eventos de
  ponteiro também funcionam em telas sensíveis ao toque.
- **Alternatives considered**: FullCalendar, Pinia, Axios e Tailwind, dispensados pelo Princípio IV.

## 13. Nomes no código

- **Decision**: termos do domínio, tabelas e campos da API em português sem acento, como na
  especificação; sufixos técnicos em inglês, como `Controller`, `Service` e `Repository`.
- **Rationale**: a constituição exige que o código reflita os termos das especificações.
- **Alternatives considered**: tudo em inglês (criaria um segundo vocabulário).
