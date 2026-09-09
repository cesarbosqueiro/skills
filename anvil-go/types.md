# Tipos, validade e ownership Go

## Zero value e nil

Todo tipo exportado define seu zero value: válido e útil, ou rejeitado nas operações que precisam de invariantes.
Campos privados e construtores não impedem um consumidor de criar um struct exportado vazio.
Não permitir que zero inválido se torne autorização concedida, preço válido ou configuração permissiva.
Interfaces com ponteiro tipado nil não são interfaces nil; contratos definem se aceitam ponteiros e validam fronteiras.
Construtores retornam concreto e error quando validar pode falhar; não retornam interface para esconder invariantes.

## Vocabulário fechado

Tipo nomeado e iota não impedem conversão de inteiro desconhecido. Parser rejeita valor fora do vocabulário.
Escolher zero inválido para casos em que sucesso implícito seria perigoso; validar antes de decisão sensível.
String persistida tem valor explícito e estável. Não persistir ordinal iota como protocolo evolutivo.
Método privado em interface restringe implementação direta, mas embedding externo ainda pode satisfazê-la.
Não anunciar sealed em runtime. Discriminação trata valores, ponteiros e variantes desconhecidas conforme contrato.
Fechamento estrito exige representação concreta encapsulada e discriminador validado, não uma promessa de type switch.

## Imutabilidade

Copiar struct ou clonar slice/map é cópia rasa. Determinar ownership de cada referência aninhada.
Coleção genérica pode garantir apenas estrutura imutável se elementos forem mutáveis; declarar esse contrato.
Não devolver slice/map interno mutável. Clonar ou expor iteração sobre valores com ownership seguro.
Withers retornam cópia independente da parte alterada. Estado compartilhado tem mutex ou protocolo de canais.
Não usar embedding só para copiar campos; métodos promovidos ampliam API e podem violar encapsulamento.

## Entrada externa

Formato conhecido decodifica DTO de transporte tipado. Any e json.RawMessage ficam em parser dinâmico quando necessário.
Limitar body e profundidade, definir tratamento de campos desconhecidos e rejeitar JSON adicional após o documento.
Para interfaces numéricas usar json.Number e validação de faixa; não converter IDs ou dinheiro para float64.
Distinguir ausente/null/zero com representação de presença quando o contrato exigir PATCH ou atualização parcial.
Validação constrói domínio somente depois de tipo, intervalo e invariantes confirmados.
Dinheiro inclui moeda/escala; instantes usam time.Time com fronteira de fuso explícita; duração tem unidade no tipo.
Generics precisam de reutilização real; nomes de parâmetros genéricos são completos, como TEntity e TIdentifier.

## Fontes

- [Especificação Go](https://go.dev/ref/spec).
- [Clone de slices](https://pkg.go.dev/slices#Clone).
- [JSON](https://pkg.go.dev/encoding/json).
