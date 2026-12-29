# Feature Specification: Gerenciador de Estudo Gamificado

**Feature Branch**: `001-gerenciador-estudo` (branch ainda não criada)

**Created**: 2026-12-29

**Status**: Draft

**Input**: User description: "O gerenciador de estudo sera uma plataforma web onde as pessoas vao poder gerir seus estudos, primeiro eles terao um calendario interativo onde vao poder organizar por dias os seus estudos, poderao criar a matéria que estao estudando nesse momento, a cada dia passado eles vao ganhar uma moeda por terem completado o estudo, o portal tera uma gamificação de exp onde cada sessao de estudo deverá ter um timing pre definido pelo o estudante. os timings sao 15 min, 25 min, 30 min 90min. cada timing vai da exp diferenten para cada tempo fornecido. A cada estudo eu quero que tenha uma imagem de um neuronio crescendo, quanto mais estudarem novos neuronios crescem e na pagina inicial eu quero que eles vejam um grid de quantos neuronios vai ter. Tambem teremos uma loja onde a pessoa vai poder comprar skins de neuronios onde eles vao poder usar as moedas recebidas. Teremos um top leadboard. E outra coisa um historico para cada usuario ver quanto tempo estudou. E claro login senha recuperar senha e cadastro basicos. por enquanto nao vou adicionar email ou notificação, entao essa parte de cadastro tem que ser mais liberado sem a necessidade de email e tals. O front devera ter cores leves agradaveis aos olhos light mode e dark mode."

## Clarifications

### Session 2026-12-29

- Q: Sair da conta em um aparelho encerra os demais? → A: Não, o acesso é por aparelho.
- Q: A pessoa pode excluir a própria conta e o que acontece com os dados? → A: Sim, ela mesma exclui,
  com 30 dias para se arrepender antes de os dados serem apagados.
- Q: Quem está conectado e sabe a senha atual pode trocá-la sozinho? → A: Sim; os outros aparelhos são
  desconectados e o atual continua conectado.
- Q: Os neurônios do grid mudam conforme a duração da sessão? → A: Sim, mudam de tamanho: quanto mais
  longa a sessão, maior o neurônio.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Criar conta e entrar (Priority: P1)

Uma pessoa cria sua conta só com nome de usuário e senha, sem informar e-mail, e passa a acessar seus
dados de estudo. Se esquecer a senha, pede a um administrador que a redefina.

**Why this priority**: progresso, moedas e histórico pertencem a uma conta; as demais histórias
dependem dela.

**Independent Test**: cadastrar uma conta, sair, entrar de novo e recuperar o acesso com uma senha
temporária gerada por um administrador.

**Acceptance Scenarios**:

1. **Given** um visitante sem conta, **When** informa um nome de usuário disponível e uma senha
   válida, **Then** a conta é criada e ele entra na plataforma sem confirmação por e-mail.
2. **Given** um nome de usuário já existente, **When** um visitante tenta cadastrá-lo, mesmo variando
   maiúsculas e minúsculas, **Then** o cadastro é recusado com uma mensagem clara.
3. **Given** um usuário cadastrado, **When** informa credenciais corretas, **Then** vê sua página
   inicial.
4. **Given** uma tentativa de login incorreta, **When** ela é enviada, **Then** a mensagem de erro não
   revela se o errado foi o usuário ou a senha.
5. **Given** um visitante que esqueceu a senha, **When** escolhe "Esqueci minha senha", **Then** vê a
   orientação para pedir a redefinição a um administrador.
6. **Given** um administrador autenticado, **When** localiza a conta pelo nome de usuário e confirma a
   redefinição, **Then** recebe uma senha temporária, exibida uma única vez, a senha antiga deixa de
   funcionar e os acessos abertos daquela conta são encerrados.
7. **Given** um usuário com senha temporária válida, **When** entra com ela, **Then** precisa definir
   uma nova senha antes de usar qualquer outra função.
8. **Given** um usuário comum, **When** tenta acessar a área administrativa, **Then** o acesso é
   negado.
9. **Given** um visitante não autenticado, **When** tenta abrir uma página interna, **Then** é levado
   ao login.
10. **Given** um usuário conectado em dois aparelhos, **When** sai em um deles, **Then** continua
    conectado no outro.
11. **Given** um usuário autenticado, **When** pede a exclusão da conta e a confirma com a senha,
    **Then** é desconectado de todos os aparelhos, sai do leaderboard e é informado da data em que os
    dados serão apagados.
12. **Given** uma conta com exclusão pedida há menos de 30 dias, **When** a pessoa entra e escolhe
    desistir, **Then** a conta volta ao normal com todos os dados preservados.
13. **Given** uma conta cuja exclusão foi pedida há 30 dias, **When** o prazo termina, **Then** ela e
    seus dados são apagados definitivamente e não é mais possível entrar.
14. **Given** um usuário conectado em dois aparelhos, **When** troca a senha em um deles informando a
    atual, **Then** continua conectado nele, é desconectado do outro e só a nova senha funciona.
15. **Given** um usuário autenticado, **When** tenta trocar a senha informando a atual incorretamente,
    **Then** a troca é recusada e nada muda.

---

### User Story 2 - Estudar com tempo definido e fazer um neurônio crescer (Priority: P1)

O estudante cria uma matéria, escolhe 15, 25, 30 ou 90 minutos e inicia a sessão. Durante a contagem,
vê um neurônio crescer. Ao concluir, ganha XP e uma moeda, e o neurônio passa a fazer parte do grid da página
inicial.

**Why this priority**: é o núcleo da plataforma e entrega valor mesmo sem calendário ou loja.

**Independent Test**: criar uma matéria, concluir uma sessão e conferir o XP, a moeda e o novo
neurônio no grid.

**Acceptance Scenarios**:

1. **Given** um estudante autenticado, **When** cria a matéria "Matemática", **Then** ela fica
   disponível para suas sessões e só ele a vê.
2. **Given** uma matéria, **When** o estudante escolhe uma das quatro durações e inicia, **Then** vê o
   tempo restante, o XP que ganhará e um neurônio no estágio inicial.
3. **Given** uma sessão em andamento, **When** o tempo avança, **Then** o neurônio evolui visualmente
   em proporção ao tempo decorrido.
4. **Given** uma sessão em andamento, **When** o tempo escolhido termina, **Then** ela é concluída, o
   XP daquela duração e 1 moeda são somados e um neurônio novo aparece no grid.
5. **Given** uma sessão em andamento, **When** o estudante a cancela e confirma, **Then** não recebe
   XP, moeda nem neurônio.
6. **Given** uma sessão em andamento, **When** o estudante recarrega ou reabre a página, **Then** vê o
   tempo restante correto.
7. **Given** sessões concluídas de 15, 25, 30 e 90 minutos, **When** o estudante vê o grid, **Then** os
   quatro neurônios têm tamanhos diferentes, do menor para o maior conforme a duração.
8. **Given** um estudante sem sessões concluídas, **When** abre a página inicial, **Then** vê um grid
   vazio com um convite para iniciar o primeiro estudo.

---

### User Story 3 - Organizar os estudos no calendário (Priority: P2)

O estudante planeja no calendário quais matérias vai estudar em cada dia, reorganiza o plano e inicia
sessões a partir dele.

**Why this priority**: transforma sessões avulsas em uma rotina; depende de matérias e sessões.

**Independent Test**: planejar um estudo para hoje, movê-lo para outro dia e de volta, iniciar a
sessão por ele e vê-lo marcado como concluído.

**Acceptance Scenarios**:

1. **Given** o calendário mensal, **When** o estudante escolhe hoje ou um dia futuro, uma matéria e
   uma duração, **Then** o estudo planejado aparece naquele dia.
2. **Given** um estudo pendente, **When** o estudante o arrasta ou edita para outro dia válido,
   **Then** ele passa a aparecer no novo dia.
3. **Given** um estudo planejado para hoje, **When** o estudante o inicia e conclui a sessão, **Then**
   ele aparece como concluído.
4. **Given** um estudo pendente de um dia que já passou, **When** o estudante abre o calendário,
   **Then** ele aparece como não realizado.
5. **Given** um estudo pendente, **When** o estudante o exclui, **Then** ele some do calendário.

---

### User Story 4 - Consultar o histórico (Priority: P2)

O estudante consulta quanto tempo estudou, por período e por matéria, e vê suas sessões anteriores.

**Why this priority**: mostra a evolução real e foi pedido para todos os usuários.

**Independent Test**: concluir sessões de matérias e durações diferentes e conferir os totais e a
lista.

**Acceptance Scenarios**:

1. **Given** sessões concluídas, **When** o estudante abre o histórico, **Then** vê o tempo total e a
   lista da mais recente para a mais antiga, com data, matéria, duração e XP.
2. **Given** sessões em datas e matérias diferentes, **When** filtra por período ou matéria, **Then**
   a lista e os totais refletem apenas o filtro.
3. **Given** uma sessão cancelada, **When** o estudante consulta o histórico, **Then** ela não aparece
   nem entra nos totais.

---

### User Story 5 - Usar moedas para comprar skins (Priority: P3)

O estudante usa na loja as moedas ganhas a cada sessão concluída para comprar skins que mudam a
aparência dos seus neurônios.

**Why this priority**: incentiva a constância, mas depende das sessões já funcionarem.

**Independent Test**: concluir sessões até ter saldo suficiente, comprar uma skin, ativá-la e vê-la
aplicada no grid.

**Acceptance Scenarios**:

1. **Given** uma sessão em andamento de qualquer duração, **When** ela é concluída, **Then** o saldo
   do estudante aumenta em exatamente 1 moeda.
2. **Given** um estudante que já concluiu sessões hoje, **When** conclui mais uma, **Then** recebe
   outra moeda, sem limite diário.
3. **Given** saldo suficiente, **When** confirma a compra de uma skin, **Then** o preço é descontado
   uma única vez e a skin passa a ser sua permanentemente.
4. **Given** saldo insuficiente, **When** tenta comprar, **Then** a compra é recusada e o saldo não
   muda.
5. **Given** uma skin adquirida, **When** o estudante a ativa, **Then** todos os seus neurônios,
   existentes e futuros, passam a usá-la.

---

### User Story 6 - Comparar-se no leaderboard (Priority: P3)

O estudante vê o ranking dos usuários com mais XP e sua própria posição.

**Why this priority**: adiciona motivação social, mas só faz sentido com usuários acumulando XP.

**Independent Test**: criar contas com valores de XP diferentes e conferir ordem e posição própria.

**Acceptance Scenarios**:

1. **Given** usuários com XP, **When** o estudante abre o leaderboard, **Then** vê os 10 primeiros em
   ordem decrescente, com posição, nome de usuário e XP.
2. **Given** um estudante com XP fora dos 10 primeiros, **When** abre o leaderboard, **Then** também
   vê sua posição e seu XP.
3. **Given** dois usuários com o mesmo XP, **When** o ranking é exibido, **Then** fica à frente quem
   atingiu aquele total primeiro.

---

### User Story 7 - Usar uma interface confortável em modo claro ou escuro (Priority: P3)

O estudante usa a plataforma com cores suaves e escolhe entre modo claro e escuro, conforme o ambiente
e sua preferência.

**Why this priority**: sessões longas pedem conforto visual, mas as funções principais não dependem da
troca de tema. A paleta suave vale desde a primeira tela entregue.

**Independent Test**: abrir a plataforma em dispositivos configurados em modo claro e escuro, trocar o
tema, sair, entrar de novo e conferir que a escolha foi mantida.

**Acceptance Scenarios**:

1. **Given** um visitante que nunca escolheu um tema, **When** abre a plataforma, **Then** ela usa o
   modo claro ou escuro configurado no dispositivo, ou o claro se não houver configuração.
2. **Given** qualquer tela, **When** a pessoa troca o tema, **Then** toda a interface muda
   imediatamente, sem recarregar a página nem perder dados digitados.
3. **Given** um estudante que escolheu um tema, **When** entra na conta em outro dispositivo, **Then**
   o tema escolhido é aplicado.
4. **Given** uma sessão de estudo em andamento, **When** o estudante troca o tema, **Then** a contagem
   e o crescimento do neurônio continuam sem interrupção.

### Edge Cases

- **Página fechada ou conexão perdida**: a contagem continua; a sessão é concluída no horário
  previsto e aparece quando o estudante voltar.
- **Várias abas ou dispositivos**: só pode existir uma sessão em andamento por usuário; uma segunda é
  recusada, com acesso à que está ativa.
- **Relógio do dispositivo alterado**: não antecipa a conclusão nem muda o dia considerado.
- **Conclusão repetida**: a mesma sessão nunca gera XP, neurônio ou moeda mais de uma vez.
- **Sessão que atravessa a meia-noite**: pertence ao dia em que termina. Se veio do calendário, o
  estudo planejado é concluído mesmo que seu dia tenha passado.
- **Estudo planejado cancelado durante a sessão**: volta a ficar pendente e pode ser reiniciado se o seu
  dia ainda não passou; caso contrário, passa a não realizado.
- **Matéria com histórico removida**: é arquivada; o histórico permanece e estudos pendentes dela são
  excluídos após confirmação.
- **Senha temporária vencida ou perdida**: não permite entrar; o administrador precisa gerar outra,
  que invalida a anterior.
- **Conta inexistente na redefinição**: o administrador é informado de que o usuário não existe.
- **Administrador sem acesso**: outro administrador redefine a senha; se não houver outro, a equipe
  que opera a plataforma recupera o acesso.
- **Exclusão com sessão de estudo em andamento**: a sessão é cancelada, sem recompensa.
- **Nome de usuário de conta em exclusão**: continua reservado até os dados serem apagados e depois
  fica disponível.
- **Compras simultâneas**: o saldo nunca fica negativo e uma skin nunca é cobrada duas vezes.
- **Tema do dispositivo alterado durante o uso**: a interface acompanha a mudança somente se a pessoa
  ainda não escolheu um tema.
- **Cores e imagens nos dois temas**: cores de matérias, neurônios e skins continuam distinguíveis do
  fundo nos modos claro e escuro.
- **Muitos neurônios**: o grid mostra o total e carrega os neurônios em partes.

## Requirements *(mandatory)*

### Functional Requirements

**Conta e acesso**

- **FR-001**: O sistema MUST permitir cadastro apenas com nome de usuário e senha, sem pedir e-mail,
  telefone ou confirmação externa.
- **FR-002**: O nome de usuário MUST ser único, sem diferenciar maiúsculas de minúsculas, e ter de 3 a
  20 caracteres entre letras sem acento, números e sublinhado.
- **FR-003**: A senha MUST ter no mínimo 8 caracteres.
- **FR-004**: Usuários MUST poder entrar com nome de usuário e senha em vários aparelhos ao mesmo
  tempo. Sair MUST encerrar somente o acesso do aparelho usado.
- **FR-005**: O sistema MUST permitir que administradores localizem uma conta pelo nome de usuário e
  redefinam sua senha, mediante confirmação. A tela de login MUST orientar quem esqueceu a senha a
  procurar um administrador.
- **FR-006**: Quando um administrador redefine a senha, o sistema MUST invalidar a senha anterior e
  todos os acessos abertos da conta.
- **FR-007**: Após 5 tentativas consecutivas malsucedidas de login para uma conta, o sistema MUST
  bloquear novas tentativas por 15 minutos. A redefinição por um administrador MUST remover o
  bloqueio.
- **FR-008**: Cada usuário MUST acessar somente seus próprios dados, exceto o que é exibido no
  leaderboard e o acesso administrativo previsto em FR-036.
- **FR-034**: A redefinição MUST gerar uma senha temporária aleatória, exibida uma única vez ao
  administrador, válida por 24 horas e para um único acesso.
- **FR-035**: Quem entra com senha temporária MUST definir uma nova senha antes de usar qualquer outra
  função.
- **FR-036**: A área administrativa MUST ser restrita a administradores e limitada à redefinição de
  senhas. Ela MUST NOT expor senhas atuais nem dados de estudo de outros usuários.
- **FR-037**: Cada redefinição MUST registrar o administrador, a conta afetada e o momento, sem
  registrar a senha temporária.
- **FR-038**: O cadastro público MUST criar somente contas comuns.
- **FR-046**: Usuários autenticados MUST poder trocar a própria senha informando a atual. A troca MUST
  invalidar a senha anterior e encerrar os acessos dos outros aparelhos, mantendo o atual.
- **FR-043**: Usuários MUST poder pedir a exclusão da própria conta, confirmando com a senha. O pedido
  MUST encerrar todos os acessos e retirar a conta do leaderboard imediatamente.
- **FR-044**: Durante 30 dias após o pedido, entrar na conta MUST permitir somente desistir da exclusão
  ou sair. Desistir MUST restaurar o acesso, os dados e a posição no leaderboard.
- **FR-045**: Encerrados os 30 dias, o sistema MUST apagar definitivamente, em até 24 horas, a conta e
  todos os dados ligados a ela, inclusive sua identificação nos registros de redefinição de senha.

**Matérias**

- **FR-009**: Usuários MUST poder criar, renomear e arquivar matérias, com nome de até 60 caracteres e
  uma cor.
- **FR-010**: O nome MUST ser único entre as matérias ativas do usuário.
- **FR-011**: Arquivar uma matéria MUST preservar suas sessões e impedir novos planos e sessões.
  Uma matéria com sessão em andamento MUST NOT ser arquivada.

**Sessões, XP e neurônios**

- **FR-012**: Toda sessão MUST ter uma matéria e uma duração de 15, 25, 30 ou 90 minutos, escolhida
  antes do início e imutável depois.
- **FR-013**: Cada usuário MUST ter no máximo uma sessão em andamento.
- **FR-014**: O sistema MUST concluir a sessão somente quando a duração integral tiver decorrido, sem
  depender do relógio do dispositivo ou de a página estar aberta.
- **FR-015**: Usuários MUST poder cancelar uma sessão em andamento, mediante confirmação e sem
  recompensa. Sessões MUST NOT ser pausadas.
- **FR-016**: Uma sessão concluída MUST conceder XP uma única vez: 15 min = 15 XP; 25 min = 30 XP;
  30 min = 40 XP; 90 min = 150 XP.
- **FR-017**: A sessão em andamento MUST exibir um neurônio com pelo menos 5 estágios visuais de
  crescimento distribuídos ao longo da duração.
- **FR-018**: Cada sessão concluída MUST gerar exatamente um neurônio adulto para o usuário, em um de
  quatro tamanhos visivelmente distintos, crescentes conforme a duração de 15, 25, 30 ou 90 minutos.
  O tamanho MUST ser mantido ao trocar de skin.
- **FR-019**: A página inicial MUST exibir o grid de neurônios do usuário, o total de neurônios, o XP
  e o saldo de moedas.

**Calendário**

- **FR-020**: O sistema MUST oferecer um calendário mensal navegável com os estudos de cada dia.
- **FR-021**: Usuários MUST poder criar estudos planejados com matéria, dia e duração, inclusive
  vários no mesmo dia, somente para hoje ou datas futuras.
- **FR-022**: Usuários MUST poder editar, mover e excluir estudos pendentes. Mover MUST ser possível
  também sem arrastar.
- **FR-023**: Usuários MUST poder iniciar uma sessão a partir de um estudo planejado para hoje, com
  matéria e duração já definidas, ou iniciar uma sessão avulsa.
- **FR-024**: Cada estudo planejado MUST aparecer como pendente, concluído ou não realizado. Só a
  conclusão de uma sessão iniciada por ele MUST marcá-lo como concluído.

**Moedas, loja e skins**

- **FR-025**: Cada sessão concluída MUST conceder exatamente 1 moeda, uma única vez, qualquer que seja
  a duração e sem limite diário.
- **FR-026**: A loja MUST listar as skins com imagem, nome, preço e situação: disponível, adquirida
  ou ativa.
- **FR-027**: O sistema MUST oferecer uma skin padrão gratuita e pelo menos 5 skins pagas no
  lançamento, com preços de 3 a 30 moedas.
- **FR-028**: A compra MUST exigir confirmação e saldo suficiente, ser permanente e ocorrer no máximo
  uma vez por skin e usuário.
- **FR-029**: Usuários MUST ter exatamente uma skin ativa e poder trocá-la entre as adquiridas e a
  padrão.
- **FR-030**: Moedas MUST ser obtidas somente por estudo e MUST NOT ser compradas ou transferidas.
  Gastar moedas MUST NOT alterar o XP.

**Histórico e leaderboard**

- **FR-031**: O histórico MUST mostrar o tempo total estudado, o tempo por matéria e as sessões
  concluídas, com filtros por período e matéria.
- **FR-032**: O leaderboard MUST classificar usuários pelo XP total acumulado, exibindo os 10
  primeiros e a posição do usuário atual. Quem não tem XP MUST NOT ser classificado.
- **FR-033**: O leaderboard MUST expor somente posição, nome de usuário e XP. O cadastro MUST avisar
  que o nome de usuário será público entre os participantes.

**Aparência**

- **FR-039**: Todas as telas MUST ter modo claro e modo escuro, com a opção de troca acessível em
  qualquer tela, inclusive no login e no cadastro.
- **FR-040**: Sem escolha da pessoa, o tema MUST seguir a configuração do dispositivo. A escolha feita
  MUST prevalecer, ser mantida no dispositivo e, para usuários autenticados, ser salva na conta. Ao
  entrar, o tema salvo na conta MUST prevalecer sobre o do dispositivo.
- **FR-041**: A interface MUST usar uma paleta única de cores suaves, de baixa saturação, com variantes
  para os dois temas. Fundos MUST NOT ser branco puro nem preto puro, e cores intensas MUST ficar
  restritas a pequenos destaques, alertas e artes de neurônios e skins.
- **FR-042**: Nos dois temas, o contraste com o fundo MUST ser de no mínimo 4,5:1 para textos e 3:1
  para textos grandes, ícones e controles. Nenhuma informação MUST depender somente da cor.

### Key Entities *(include if feature involves data)*

- **Usuário**: pessoa com conta; tem nome de usuário, credencial, XP total, saldo de moedas, skin
  ativa, preferência de tema, papel, comum ou administrador, e situação, ativa
  ou em exclusão, com a data do pedido.
- **Matéria**: assunto criado por um usuário; tem nome, cor e situação ativa ou arquivada.
- **Estudo planejado**: intenção de estudar uma matéria em um dia por uma duração; tem uma situação.
- **Sessão de estudo**: execução cronometrada de uma matéria; tem duração, início, término, situação e
  XP, e pode vir de um estudo planejado.
- **Neurônio**: resultado visual de uma sessão concluída; pertence a um usuário e tem tamanho definido
  pela duração da sessão.
- **Acesso**: entrada de um usuário em um aparelho; pode ser encerrado individualmente.
- **Redefinição de senha**: registro de qual administrador redefiniu qual conta e quando.
- **Movimentação de moedas**: ganho por sessão concluída ou gasto em compra; explica o saldo do usuário.
- **Skin**: aparência disponível na loja; tem nome, imagem e preço.
- **Skin adquirida**: vínculo permanente entre usuário e skin, com a data da compra.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 90% dos novos usuários concluem o cadastro em menos de 1 minuto.
- **SC-002**: 90% dos novos usuários criam uma matéria e iniciam a primeira sessão em menos de 2
  minutos após o cadastro, sem ajuda.
- **SC-003**: 100% das sessões concluídas geram exatamente um neurônio, uma moeda e o XP correspondente, sem
  duplicações ou perdas.
- **SC-004**: O tempo total do histórico corresponde à soma das sessões concluídas em 100% dos casos.
- **SC-005**: Em nenhum caso o saldo de moedas fica negativo ou difere da soma de ganhos menos gastos.
- **SC-006**: Recompensas aparecem para o estudante em até 5 segundos após o fim da sessão, com a
  página aberta e conexão ativa.
- **SC-007**: 95% das aberturas da página inicial, do calendário, do histórico e do leaderboard
  mostram o conteúdo em até 2 segundos com 500 usuários simultâneos.
- **SC-008**: 90% dos usuários conseguem planejar um estudo no calendário na primeira tentativa.
- **SC-009**: 100% das telas atendem aos contrastes mínimos definidos nos modos claro e escuro.
- **SC-010**: Em avaliação com usuários, pelo menos 80% consideram as cores confortáveis (nota 4 ou 5
  de 5) em cada um dos temas.

## Assumptions

- **Um neurônio por sessão**: "a cada estudo" foi interpretado como um neurônio que cresce durante a
  sessão e entra no grid ao final; a duração muda o tamanho, não a quantidade.
- **Valores de XP**: não foram informados; os de FR-016 premiam proporcionalmente mais as sessões
  longas.
- **Skin única**: a skin ativa vale para todos os neurônios, não para cada um separadamente.
- **Confiança no estudante**: a plataforma mede o tempo decorrido, não verifica se a pessoa estudou de
  fato.
- **Fuso horário**: o dia segue o horário de Brasília para todos os usuários.
- **Moeda por sessão**: esta regra, decidida em 2026-12-29, substitui a moeda diária da descrição
  original.
- **Contato com o administrador**: o pedido de redefinição, a verificação de identidade e a entrega da
  senha temporária acontecem fora da plataforma.
- **Administradores**: são contas designadas pela equipe que opera a plataforma, sem tela para
  promover usuários.
- **Catálogo da loja**: é definido pela equipe do projeto e não é editável na área administrativa.
- **Imagens**: as artes dos neurônios e das skins precisam ser produzidas ou licenciadas pelo projeto.
- **Paleta**: "cores leves" foi interpretado como tons suaves e pouco saturados; os tons exatos serão
  definidos no design, dentro dos limites de FR-041 e FR-042.
- **Interface**: em português do Brasil, utilizável em navegadores de computador e celular.
- **Fora do escopo**: e-mail, notificações, login social, aplicativo nativo, níveis de XP, amigos,
  rankings por período, pagamentos, pausa de sessão e estudos recorrentes no calendário.
