---
name: anvil-php-74
description: >-
  Engenharia PHP 7.4 para bibliotecas e domínio sem Laravel; use ao escrever, revisar ou refatorar PHP.
---

# PHP sênior 7.4

Escopo exclusivo: PHP 7.4, bibliotecas e aplicações sem acoplamento a framework.

## Leitura por demanda

- [quality.md](quality.md): limites, lint e fluxo de validação.
- [architecture.md](architecture.md): módulos, padrões e falhas.
- [types.md](types.md): tipagem, compatibilidade e imutabilidade.
- [testing.md](testing.md): contratos e fakes.

Ler `quality.md` antes de produzir ou revisar código.

## Regras PHP

- `declare(strict_types=1);` em todo arquivo PHP próprio, inclusive configuração e testes.
- Classes finais por padrão. Value objects imutáveis; estado mutável tem dono e justificativa externa ao código.
- Dependências explícitas por construtor; funções puras recebem argumentos. Nenhum service locator ou global mutável.
- Tipos nativos em todas as posições suportadas. PHPDoc somente quando acrescenta informação verificável necessária.
- Refinar entrada externa na borda; nenhum valor dinâmico não validado atravessa o domínio.
- Não substituir validação por cast, `@var` inventado ou `assert` que possa estar desativado em produção.
- Aplicar padrões conforme `architecture.md`; nenhuma camada ou interface é criada apenas por cerimônia.
- Contratos de erro, recursos e testes seguem os documentos deste próprio pacote.
