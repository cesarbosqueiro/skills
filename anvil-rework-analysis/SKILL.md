---
name: anvil-rework-analysis
description: >-
  Investigar retrabalho em cartão Jira: achar o commit e o cartão de origem, entender por que a mudança foi feita
  assim e garantir que a correção não desfaz requisitos de cartões anteriores.
---

# Análise de retrabalho

$ARGUMENTS

Use quando um cartão relata defeito em código que já foi alterado por outros cartões, ou quando for preciso
decidir se o cartão é retrabalho, de qual cartão, e por que a alteração de origem ficou daquela forma.
Executar na raiz do projeto-alvo; todos os caminhos citados são relativos a ela.
Pacote independente; usa apenas os scripts `.windsurf/skills/` do projeto-alvo.

## Fluxo

1. Ler [quality.md](quality.md), [inputs.md](inputs.md) e [method.md](method.md).
2. Coletar o cartão do retrabalho e localizar no código o ponto exato do sintoma.
3. Rastrear a linha até o commit que introduziu o comportamento, atravessando refactors e formatação.
4. Mapear commit → branch → cartão de origem; coletar cartão, MR e discussão do review.
5. Classificar a intenção da alteração de origem: requisito, decisão de review, efeito colateral ou refactor.
6. Levantar o histórico de cartões dos mesmos arquivos e executar [regression-check.md](regression-check.md).
7. Preencher [assets/rework-report.md](assets/rework-report.md) e salvar em `reviews/rework-<CARTAO>.md`.
8. Responder conforme [quality.md](quality.md#forma): conclusão, regressões, arquivo e próxima ação.

## Saídas

- Conclusão binária: é ou não é retrabalho; sendo, de qual cartão e de qual commit.
- Explicação do porquê: o que o cartão de origem pedia e qual decisão no diff produziu o defeito.
- Matriz de regressão: requisitos quebrados ou em risco, hoje e com a correção.
- Texto pronto para os campos "Descrição da Análise do Retrabalho" do Jira.

Não alterar código, não commitar e não comentar no Jira ou no MR sem pedido explícito.
Correções sugeridas entram no relatório; a implementação é outra tarefa.
