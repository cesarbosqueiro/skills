# Verificação de regressão entre cartões

Objetivo: provar que o código atual e a correção proposta preservam o que cada cartão anterior entregou.

## Matriz

Montar uma linha por cartão que tocou o fluxo:

| Cartão | Requisito entregue | Commit | Vale no código atual? | Vale com a correção? | Evidência |
| --- | --- | --- | --- | --- | --- |

- Requisito vem dos critérios de aceite ou do DoD do cartão, não da mensagem do commit.
- Performance e timeout também são requisitos: número de comandos, consultas ou chamadas externas por item.
- "Vale" exige evidência: teste existente que cubra o cenário, script de reprodução ou leitura linha a linha.
- Requisito sem teste que o cubra é marcado como risco, mesmo quando vale.

## Como provar

- Reproduzir com o código real e entrada mínima, fora do repositório, carregando o bootstrap do pacote.
- Para cada requisito sem teste, propor o teste de regressão: nome, entrada e asserção principal.
- Testar a proposta contra o código antigo: o teste novo deve falhar antes da correção e passar depois.
- Comparar a suíte do pacote antes e depois; falha pré-existente é listada como tal e não bloqueia.

## Resultado

- Requisito anterior quebrado no código atual: nova regressão; registrar cartão e commit que a causaram.
- Requisito anterior quebrado pela correção proposta: a proposta é rejeitada e reescrita.
- Defeito do cartão atual explicado só em parte: listar o que falta e o dado do ambiente necessário.
