# Contrato: Interface

Textos em português do Brasil. Dados e erros vêm de [api.yaml](./api.yaml).

## Telas

| Endereço | Tela | Quem acessa |
|----------|------|-------------|
| `/entrar` | Login, com a orientação de procurar um administrador | visitante |
| `/cadastro` | Cadastro, com o aviso de que o nome de usuário é público | visitante |
| `/` | Início: grid, total de neurônios, XP, moedas e iniciar estudo | conta ativa |
| `/sessao` | Cronômetro e neurônio em crescimento | conta ativa |
| `/materias` | Matérias | conta ativa |
| `/calendario` | Calendário mensal | conta ativa |
| `/historico` | Totais, filtros e sessões | conta ativa |
| `/loja` | Skins | conta ativa |
| `/leaderboard` | 10 primeiros e posição própria | conta ativa |
| `/conta` | Trocar senha e excluir conta | conta ativa |
| `/nova-senha` | Definir nova senha | `troca_de_senha_obrigatoria` |
| `/exclusao` | Data da exclusão, desistir ou sair | `em_exclusao` |
| `/admin` | Localizar conta e redefinir senha | administrador com conta ativa |

O redirecionamento por situação é só conveniência; a API sempre aplica a regra.

## Comportamentos

- **Cronômetro**: calcula o restante com `agora` e `termina_em` do servidor e um relógio monotônico do
  navegador. Ao zerar ou quando a página volta a ficar visível, consulta `GET /sessoes/atual`; se a
  consulta falhar, repete a cada 2 segundos.
- **Estágios do neurônio**: 1 de 0% a 19%, 2 de 20% a 39%, 3 de 40% a 59%, 4 de 60% a 79% e 5 de 80%
  a 100% do tempo.
- **Tamanhos no grid**: 40, 52, 64 e 88 px. Cada neurônio informa matéria, duração e data em texto
  acessível.
- **Calendário**: arrastar move um estudo pendente; o formulário de edição permite o mesmo sem arrastar.
- **Confirmação obrigatória**: cancelar sessão, arquivar matéria (com a quantidade de estudos pendentes
  que serão excluídos), comprar skin, redefinir senha e excluir conta.
- **Estados**: toda tela com dados tem carregando, vazio e erro com nova tentativa.
- **Movimento**: animações são desligadas quando o aparelho pede movimento reduzido.

## Tema

- Ordem de precedência: tema salvo na conta, tema salvo no aparelho, configuração do aparelho, claro.
- O tema é aplicado antes da primeira pintura, em um atributo do elemento raiz.
- O botão de troca aparece em todas as telas. Com a conta ativa, a escolha também é salva nela.

## Paleta

Contrastes calculados pela fórmula da WCAG sobre `fundo` e `superficie`; a coluna mostra o menor valor
entre os dois.

| Token | Claro | Contraste | Escuro | Contraste | Uso |
|-------|-------|-----------|--------|-----------|-----|
| fundo | `#F6F4EF` | - | `#1C2326` | - | página |
| superficie | `#FCFBF8` | - | `#252E31` | - | cartões |
| texto | `#2F3A3D` | 10,65 | `#E3E7E4` | 11,11 | texto principal |
| texto-suave | `#5A676A` | 5,33 | `#A9B5B3` | 6,57 | texto secundário |
| primaria | `#3F6F73` | 5,12 | `#8FC1BF` | 6,97 | ações e links |
| sobre-primaria | `#FCFBF8` | 5,44 (na primária) | `#1C2326` | 8,00 (na primária) | texto de botão |
| borda-controle | `#7A8788` | 3,38 | `#7D8C8E` | 3,97 | contorno de campos |
| perigo | `#9A4A45` | 5,55 | `#E0A09A` | 6,38 | erros |
| sucesso | `#3F6B4C` | 5,59 | `#9CC7A5` | 7,35 | confirmações |

Cores de matéria, usadas como marcador ao lado do nome, nunca como única informação nem como cor de
texto. Todas têm contraste mínimo de 3:1:

| Chave | Claro | Escuro |
|-------|-------|--------|
| azul | `#5B7FA3` | `#93B4D4` |
| verde | `#5A8767` | `#96C2A2` |
| lilas | `#8573A6` | `#B9A9D6` |
| rosa | `#A86B82` | `#DBA4B7` |
| pessego | `#A8704F` | `#DDAA8C` |
| areia | `#8C7A45` | `#CDBB85` |
| turquesa | `#4A8787` | `#8AC4C4` |
| cinza | `#75808A` | `#AEB8C0` |

O contorno principal de cada skin também deve ter contraste mínimo de 3:1 nos dois temas.
