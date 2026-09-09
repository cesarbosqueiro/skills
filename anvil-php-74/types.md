# Tipos e compatibilidade

Produzir exclusivamente sintaxe e APIs de PHP 7.4. Runtime antigo não reduz o rigor dos contratos.
Propriedades privadas tipadas, construção completa e withers de nova instância substituem readonly.
Nenhum getter devolve objeto mutável interno sem cópia ou contrato de ownership explícito.
Não usar enums, Fibers, readonly, intersection types, first-class callables, never ou typed constants.
Callbacks usam closures ou Closure::fromCallable com assinatura PHPDoc completa.
Interface composta nominal somente quando o consumidor exige simultaneamente as capacidades.
Vocabulário fechado usa value object final com factory que rejeita desconhecidos e igualdade por valor explícita.
Resultados alternativos usam variantes finais e discriminação verificada; base abstrata não sela runtime.
Assíncrono fica em adapter ou porta de fila; não simular Fibers nem criar shim implícito.
Também proibir union types nativos, mixed nativo, attributes, promotion, named arguments, nullsafe e match.
Usar PHPDoc para união e mixed somente na borda; propriedade bool/string/object/array usa tipo nativo 7.4.
Comparações de casos usam `===`; não chamar switch de estrito. Não aceitar coerção como seleção de variante.

## Validade e snapshots

- Distinguir ausente de presente com null; normalizar somente o tipo bruto esperado.
- Não converter array em string, booleano inválido em false ou valor inválido em string vazia.
- Tipar coleções como list e mapas por chave/valor; classe de coleção somente quando encapsula comportamento.
- Coleções que implementam Countable e IteratorAggregate implementam count e getIterator de verdade.
- Readonly, clone e arrays copiados não garantem imutabilidade de objetos aninhados.
- Construir snapshots com valores imutáveis ou cópias defensivas de cada referência mutável necessária.
- `@var` local não prova um dado: melhorar o tipo da origem ou validar explicitamente.
- JSON valida tamanho, profundidade, representação numérica e campos desconhecidos antes de construir domínio.
- IDs, dinheiro e datas têm formato explícito; float não representa dinheiro; nomes distinguem unidades.

## Fontes técnicas

- [Tipos PHP](https://www.php.net/manual/en/language.types.declarations.php).
- [Propriedades PHP](https://www.php.net/manual/en/language.oop5.properties.php).
- [PHPDoc no PHPStan](https://phpstan.org/writing-php-code/phpdocs-basics).
