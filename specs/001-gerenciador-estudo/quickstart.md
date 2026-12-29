# Quickstart: Validação do Gerenciador de Estudo

Roteiro para comprovar a feature depois de implementada. Os formatos estão em
[contracts/api.yaml](./contracts/api.yaml), e as regras de dados, em [data-model.md](./data-model.md).

## Preparação

```sh
cp .env.example .env                     # somente se ainda não existir
docker compose up -d --build --wait     # --build aplica mudanças do script de entrada
docker compose ps                        # inclui o serviço agendador
```

O script de entrada da API gera um `JWT_SECRET` aleatório em `backend/.env` quando ele falta, como já faz
com `APP_KEY`; não é preciso criá-lo à mão. Um valor definido manualmente é mantido e precisa ter pelo
menos 32 bytes; se for menor, a API recusa a emissão de tokens e registra o erro no log.

> A migration de `users` descarta nome e e-mail. Confira antes se há contas locais que devam ser
> preservadas.

## Testes automáticos

```sh
docker compose exec api php artisan test --testsuite=Unit
docker compose exec api php artisan test --testsuite=Feature
docker compose exec frontend npm run build
```

Esperado: tudo passa. A suíte Unit também deve passar com o serviço `mysql` parado.

Os testes controlam o relógio pela interface do domínio; nenhum espera 15 minutos reais. Casos que não
podem faltar:

- a mesma sessão concluída duas vezes ou em paralelo gera uma única recompensa;
- duas compras simultâneas não duplicam a cobrança nem deixam saldo negativo;
- uma sessão que cruza a meia-noite de Brasília pertence ao dia em que termina;
- JWT com assinatura inválida, outro algoritmo, vencido ou de acesso encerrado é recusado;
- a exclusão definitiva apaga todos os dados da conta e nenhum de outra.

## Roteiro manual

Abra `http://localhost:5173`. Os passos 2, 3 e 6 usam sessões reais de 15 minutos.

1. **Conta (US1)**: cadastre `ana_1` sem e-mail. Entre também em outro navegador e saia de um deles; o
   outro continua conectado. Troque a senha; só o aparelho usado permanece.
2. **Sessão (US2)**: crie "Matemática" e inicie 15 minutos. Recarregue a página: o tempo restante
   continua certo. Tente iniciar outra em nova aba: é recusada.
3. **Recompensa (US2)**: ao fim, em até 5 segundos aparecem 15 XP, 1 moeda e um neurônio pequeno no
   grid. Repita com a página fechada; ao voltar, a recompensa está lá.
4. **Calendário (US3)**: planeje um estudo para hoje, arraste para amanhã e devolva pelo formulário.
   Inicie por ele, cancele e veja que continua pendente.
5. **Histórico (US4)**: os totais batem com as sessões concluídas; a cancelada não aparece.
6. **Loja (US5)**: com 2 moedas, a compra de Floresta é recusada. Conclua mais uma sessão, compre-a
   e ative: todo o grid muda e o XP não.
7. **Leaderboard (US6)**: `ana_1` aparece com sua posição; uma conta sem XP não aparece.
8. **Tema (US7)**: visite todas as telas de [contracts/ui.md](./contracts/ui.md) nos dois temas, em
   largura de celular e de computador. Troque o tema durante uma sessão: a contagem não para. Entre em
   outro navegador: o tema salvo é aplicado.
9. **Administrador (US1)**: cadastre `admin_1` e execute
   `docker compose exec api php artisan conta:tornar-administrador admin_1`. Redefina a senha de `ana_1`;
   ela é desconectada, entra com a temporária e só consegue definir uma nova senha.
10. **Exclusão (US1)**: peça a exclusão de `ana_1`. Ela some do leaderboard; ao entrar, só pode desistir
    ou sair. Desista e confira que os dados voltaram.

## Fora do alcance deste ambiente

- **SC-007**, com 500 usuários simultâneos, exige um ambiente equivalente ao de produção.
- **SC-001, SC-002, SC-008 e SC-010** exigem avaliação com usuários.
