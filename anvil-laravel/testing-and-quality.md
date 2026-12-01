# Testes Laravel

Unitários puros para regras, DTOs e value objects; fakes tipados para portas próprias.
Feature tests para rota, normalização, Policy, Action, resposta e estado persistido.
Integração no mesmo SGBD da produção quando o contrato depende de locks, collation, JSON, constraints ou isolamento.
Não usar uma porcentagem genérica para justificar SQLite; selecionar engine pela semântica testada.

## Cenários essenciais

- Entrada bruta de tipo errado permanece inválida, incluindo array em texto e texto arbitrário em booleano.
- Ausente, null, vazio e false obedecem ao contrato de criação/atualização.
- Autorização negada e tenant diferente não produzem escrita, publicação ou vazamento de leitura.
- Action executada por HTTP, job e CLI mantém as mesmas restrições do caso de uso.
- Conflito de unicidade concorrente recebe resposta definida, sem esconder falha de banco diferente.
- Rollback não publica fato confirmado; commit aciona publicação no ponto correto.
- Reentrega de job após efeito aplicado não duplica o efeito externo.
- Snapshot do evento mantém o estado ocorrido mesmo se o Model mudar depois.
- Retry de deadlock não repete efeitos fora da transação.
- Discovery e boot descobrem os listeners dos diretórios adotados.

Fakes nativos de Event/Queue/Mail/Http servem à borda. AssertDispatched não prova entrega, commit ou efeito real.
Ter teste específico sem fake do mecanismo que se quer verificar; não mockar Eloquent nem usar partial mocks.
Testes transacionais precisam respeitar o gerenciador de transações da versão do framework, sem pressupostos universais.
Factories usam states semânticos. Tempo e aleatoriedade são controlados; sem sleep como sincronização.
Pest paralelo somente com isolamento de banco, cache e filas de cada processo configurado.

## Padrão clear nos testes

- Teste Pest com descrição do cenário (`it('rejects an expired coupon')`); PHPUnit usa `testCenarioDescrito`.
- Arrange, Act, Assert; uma ação por teste; `toBe` e `assertSame` para escalar, nunca comparação frouxa.
- Mock somente de interface própria (`IssueInvoiceActionInterface`), com interação relevante e proibida verificadas.
- Fake escrito à mão implementa a interface real quando o cenário precisa de estado coerente.
- Cada exceção de `@throws` tem teste com tipo e chave de mensagem esperados.
- Factory e builder de domínio produzem o mesmo objeto para a mesma entrada.

## Cobertura e arquitetura

- Projeto novo: `pest --coverage --min=99` sobre `app`, no CI e no pre-push, com PCOV ou Xdebug.
- Projeto em andamento: cobertura não pode cair; arquivo novo nasce coberto.
- [assets/tests/Unit/ArchTest.php](assets/tests/Unit/ArchTest.php) verifica `strict_types`, Action sem Facade ou
  Request, domínio sem framework e ausência de `env()` e helpers de depuração em `app`.
- Teste de arquitetura complementa a revisão: não comprova interface por Action nem proporcionalidade.
- Cobertura alta não justifica teste sem asserção de comportamento nem teste que só repete a implementação.
