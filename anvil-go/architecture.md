# Arquitetura Go

## Estrutura proporcional

Pacotes representam capacidades coesas. Separar domínio, aplicação e adapters somente onde houver fronteira real.
Interfaces de IO pertencem ao consumidor; implementações vivem fora dele e são ligadas no bootstrap.
Função pura usa tipos concretos sem interface cerimonial. Evitar pacote genérico de utilidades e dependências cíclicas.

Strategy pode ser função nomeada; Adapter traduz protocolo; Factory valida criação que realmente tem invariantes.
Functional options só para configurações independentes e numerosas; configuração final é validada antes de publicar
objeto.
Não criar Result genérico para substituir mecanicamente os retornos nativos.

## Matriz de retorno

| Situação | Contrato |
|---|---|
| Operação pode falhar | `(TValue, error)`; valor não utilizável se error não for nil |
| Consulta pode não encontrar sem falhar | `(TValue, bool, error)`; bool indica presença apenas se error for nil |
| Decisão de negócio é o produto | Tipo de decisão validado; error separado somente para falha operacional |
| Operação só produz efeito | `error` |

Não duplicar a mesma falha em bool, status e error. Rejeição de negócio em comando pode ser erro tipado quando esse
for o contrato escolhido; uma API de avaliação retorna a decisão. Não alternar convenção dentro da mesma operação.
Preservar causa com wrapping e errors.Is/errors.As; errors.Join só para falhas independentes que precisam ser mantidas.
Cancelar contexto propaga cancelamento; panic é reservado a invariante interna irrecuperável.
Não chamar log.Fatal fora do entrypoint. Logar no responsável final pelo erro, evitando repetição em cada camada.

## Concorrência e recursos

- Fan-out variável tem limite configurado e validado; usar errgroup.SetLimit ou workers com fila limitada.
- Definir se resultados parciais são descartados ou retornados; preservar ordem quando ela for contrato.
- Quem produz fecha canal quando não haverá mais envios; fechar em consumidor exige protocolo explícito.
- Send, receive e espera precisam de caminho de cancelamento quando puderem bloquear indefinidamente.
- Não copiar mutex/WaitGroup depois do primeiro uso; tipo com lock usa receiver por ponteiro.
- Shutdown deixa de aceitar trabalho, cancela ou drena o lote e aguarda com prazo máximo.
- Cancelamento não desfaz efeito já confirmado; retry exige idempotência e orçamento total.
- Fechar body, arquivo e rows pelo dono; verificar Rows.Err e erro de Close quando relevante ao contrato.
- Transação tem commit/rollback explícitos; falha de cleanup não substitui a causa primária.
- Configuração é snapshot validado no bootstrap; reload só publica configuração completa e válida.

## Persistência e observabilidade

Caso de uso declara atomicidade, isolamento e conflitos que o adapter traduz. Constraint garante unicidade real.
Entrega externa obrigatória usa outbox ou mecanismo durável equivalente; consumidor deduplica por operação.
Timeout e retry ficam no adapter responsável, sem multiplicação silenciosa de tentativas.
Logs usam slog com correlação e causa sanitizada. Não guardar parâmetros de negócio em context.Value.

## Fluxo com estágios quando necessário

Sequência fixa fica em código. Registros são congelados durante execução e duplicatas são rejeitadas.
Empate de prioridade mantém ordem de registro; observador não transforma snapshot.
Finalização ocorre uma vez no fluxo controlado, inclusive em erro; falha secundária preserva a primária.
Não construir event bus ou pipeline para uma simples chamada de função.

## Fontes

- [Context](https://pkg.go.dev/context).
- [Errgroup](https://pkg.go.dev/golang.org/x/sync/errgroup).
- [Erros](https://pkg.go.dev/errors).
