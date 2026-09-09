# Tipos e compatibilidade

Usar PHP 8.4 como mínimo deste perfil e verificar a estável mais recente para projetos novos.
Não usar recurso de uma versão posterior ao mínimo declarado sem atualizar o contrato de compatibilidade.
`final readonly class` é o padrão de value object. Property hooks não podem ser aplicados à propriedade readonly.
Classe com hooks usa encapsulamento e, quando útil, asymmetric visibility; acesso derivado não faz IO.
Union e intersection types nativos representam alternativas e capacidades simultâneas, respectivamente.
Named arguments em booleanos ou parâmetros de mesmo tipo, preservando estabilidade dos nomes públicos.
Enums representam vocabulário fechado; comportamento do próprio conceito pode ficar no enum.
Fibers exigem scheduler e adapters não bloqueantes para concorrência de IO; não tornam IO síncrono assíncrono.
Definir limite de tarefas, cancelamento, timeout e coleta de falhas; não retomar uma Fiber sem conhecer seu estado.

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
