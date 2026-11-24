# Tipos e compatibilidade

Código produzido roda sem aviso de PHP 8.0 a 8.5. A sintaxe é a de 8.0; a correção vale para todas as versões.

## Sintaxe permitida

- Promoção de construtor `private`, union types, `?Tipo`, `static` como retorno, `match`, nullsafe `?->`,
  `throw` como expressão, `Stringable` e `str_contains`/`str_starts_with`.
- Named arguments só em chamada a construtor ou função própria do pacote; nunca contra API de terceiros.
- Attributes somente os exigidos por ferramenta ou pela linguagem; regra de negócio não vive em attribute.
- `match` substitui `switch` em seleção de valor; caso não previsto cai em `default` que lança exceção nomeada.
- Proibido o que exige 8.1+: enums, `readonly`, `never`, `new` em inicializador, first-class callable,
  intersection types, `readonly class`, constantes tipadas e `#[\Override]`.
- `mixed` nativo e em PHPDoc não é usado; o tipo real é declarado ou validado.
- Proibido o que ficou depreciado até 8.5: parâmetro opcional antes de obrigatório, `null` implícito em tipo
  não anulável (`Tipo $value = null` exige `?Tipo`), propriedade dinâmica, `${var}` em string e cast não canônico.
- Vocabulário fechado, enquanto o piso for 8.0, usa classe final com constantes e factory que rejeita valor
  desconhecido; com piso 8.1, usar enum backed.

## Arrays

- Lista: `list<string>`; mapa: `array<string, FieldInterface>`; payload bruto:
  `array<string|int, bool|float|int|string|null>`.
- Shape conhecido usa `array{...}`; chave opcional usa `?:`. Loader declara o shape bruto com chaves opcionais e
  o shape normalizado com chaves obrigatórias, e só converte depois de aplicar padrões.
- Objeto de valor substitui array quando há invariante ou o mesmo shape atravessa mais de uma camada.
- `class-string<T>` para nomes de classe; `iterable<T>` ou `Iterator` para geradores.

## Borda e validação

- Entrada externa chega como `array<string, bool|float|int|string|null>`; estrutura aninhada tem shape próprio.
  `mixed`, nativo ou em PHPDoc, não é usado. Validar campo a campo com `is_string` e `is_int` antes de qualquer
  cast. Ausente, `null`, vazio e inválido são casos distintos.
- Cast sem validação, `@var` que contradiz o runtime e `assert` como validação são proibidos.
- Retorno de biblioteca sem tipo é verificado com `is_array`, `instanceof` ou comparação antes de seguir.
- Texto vindo de fora é normalizado para UTF-8 válido na borda.
- Dinheiro em inteiro na menor unidade com nome explícito (`priceInCents`); datas com fuso explícito.

## Nulidade

- Retorno anulável só quando ausência é caso normal: `findBySku(): ?ProductInterface`.
- Ausência inesperada é exceção nomeada; nunca string vazia, zero ou array vazio como sinal de erro.
- Propriedade anulável recebe valor no construtor; nenhuma propriedade tipada fica sem inicialização.
