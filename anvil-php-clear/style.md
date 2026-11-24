# Estilo de escrita

O estilo existe para que qualquer arquivo seja lido da mesma forma: contrato, estado, construção, comportamento.
Exemplos completos e verificados ficam em [assets/skeleton](assets/skeleton).

## Anatomia do arquivo

1. `<?php`, linha vazia, `declare(strict_types=1);`, linha vazia, `namespace`.
2. Imports em ordem alfabética, um por linha, sem alias salvo colisão real; nunca nome totalmente qualificado no corpo.
3. Um único tipo por arquivo; nome do arquivo igual ao nome do tipo; PSR-4 a partir de `src` e `tests`.
4. Docblock de classe somente para supressão nomeada permitida em `quality.md` ou template genérico.

## Ordem dos membros

1. Constantes públicas, depois protegidas e privadas.
2. Propriedades de estado interno com valor inicial; colaboradores e valores do construtor vêm por promoção.
3. Construtor, depois `__destruct` e `__toString` quando existirem.
4. Métodos públicos do contrato, em ordem alfabética, igual à ordem declarada na interface.
5. Métodos protegidos, depois privados, na ordem em que são chamados pela primeira vez.

Interfaces declaram métodos em ordem alfabética e não repetem docblock que a assinatura já expressa.

## Nomes

- Sufixos obrigatórios: `Interface`, `Factory`, `FactoryInterface`, `Trait`, `Exception`; prefixo `Abstract`.
- Variantes de uma família levam o conceito no nome: `InsertService`, `UpdateService`, `DeleteService`.
- Classe de teste: `NomeTest`; base abstrata de teste: `AbstractNomeTestCase`.
- Exceção nomeia a causa: `FileNotFoundException`, `DuplicateRuleException`, nunca `ErrorException` genérico.
- Constantes de chave e tipo em `UPPER_SNAKE_CASE` com prefixo do conceito: `TYPE_ERROR`, `EVENT_BEFORE`.
- Nomes declarativos em todas as variáveis, inclusive laços: `foreach ($fields as $fieldName => $field)`.

## Acessores

- Colaborador recebido no construtor é exposto pelo nome curto: `registryFactory()`, `finder()`, `translator()`.
- Valor escalar ou derivado usa `getX()`; predicado usa `isX()`, `hasX()` ou `canX()` e retorna `bool`.
- Escrita fluente em coleção ou gerenciador retorna a própria interface: `addFilter(...): FilterManagerInterface`.
- Dentro da classe, ler colaboradores pelo acessor quando ele existir; propriedade direta só no construtor.
- Nenhum setter em objeto de valor. Estado mutável existe apenas em gerenciadores, builders e acumuladores.

## Forma do código

- `! $value` com um espaço depois da negação; comparação sempre estrita com `===` e `!==`.
- Early return; nenhum `else` depois de `return` ou `throw`. Guardas de entrada no topo do método.
- `??` para valor padrão de opcional; cast explícito apenas depois de validar o tipo bruto.
- Construtor promovido quebra um parâmetro por linha, com vírgula final e `) {` na linha seguinte.
- Promoção usa sempre `private`; validação de invariante fica no corpo do construtor, antes de qualquer uso.
- Encadeamento fluente longo quebra antes de `->`, com indentação de quatro espaços.
- Closure com tipos nativos em parâmetros e retorno; `static function` quando não usar `$this`.
- Geradores com `yield` para expor coleções internas sem copiar nem permitir alteração.
- Sem comentário de implementação; nomes de métodos privados substituem comentários de bloco.

## Docblocks permitidos

- Tipo de array: `@param array<string, int|string|null> $values` e `@return list<FieldInterface>`.
- Shape de array conhecido: `@param array{name: string, required: bool} $schema`.
- `@throws` com cada exceção verificada que o método propaga, inclusive vinda de colaborador.
- `@var` em linha somente após verificação em runtime que o analisador não consegue inferir.
- `@template` e `class-string<T>` quando o tipo de retorno depende do argumento.
- Supressão nomeada conforme `quality.md`. Nenhum `@author`, `@package`, `@since`, descrição narrativa ou TODO.
