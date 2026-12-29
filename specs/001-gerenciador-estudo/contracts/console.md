# Contrato: Comandos de Operação

Executados com `docker compose exec api php artisan <comando>`. Código de saída 0 em caso de sucesso e 1
em caso de erro, com mensagem em português.

## `conta:tornar-administrador {nome_usuario}`

- Dá o papel de administrador a uma conta existente. Repetir o comando não tem efeito.
- Falha se a conta não existir ou estiver em exclusão.

## `conta:redefinir-senha {nome_usuario}`

- Mostra uma única vez uma senha temporária, com as mesmas regras da redefinição feita na área
  administrativa. Serve para recuperar o acesso quando não há outro administrador.
- O registro da redefinição fica sem administrador.
- Falha se a conta não existir.

## `conta:excluir-vencidas`

- Apaga definitivamente as contas cuja exclusão foi pedida há 30 dias ou mais e remove acessos
  vencidos. Informa somente quantidades.
- Agendado todos os dias às 03:00 no horário de Brasília. Pode ser repetido sem efeito colateral.
- Uma falha em uma conta não impede as demais; nesse caso, sai com código 1.
