---
name: anvil-php-clear
description: >-
  Engenharia PHP no estilo clear: contrato por interface, classes finais, factories e tipagem estrita
  em PHP 8.0+; use ao escrever, revisar ou refatorar PHP nesse padrão.
---

# PHP clear

Escopo: bibliotecas e aplicações PHP 8 sem framework, com sintaxe de PHP 8.0 e execução validada até 8.5.
Todo componente expõe um contrato por interface, a implementação é final e a montagem fica em factories e definições
de container. Qualidade é verificada por Pint estrito, cinco analisadores e testes com cobertura mínima de 99%.
Abstração além da interface só entra com requisito atual; complexidade sem requisito é defeito.

## Leitura por demanda

- [quality.md](quality.md): contrato comum, proporcionalidade, Pint, ferramentas, entrega e forma da resposta.
- [style.md](style.md): anatomia do arquivo, ordem dos membros, nomes, acessores e docblocks.
- [architecture.md](architecture.md): camadas, padrões aplicados, montagem, pipeline e falhas.
- [types.md](types.md): sintaxe permitida, tipos de array, shapes e validação na borda.
- [testing.md](testing.md): PHPUnit, mocks de interface, fixtures e cobertura.
- [assets/](assets): configurações das ferramentas, `composer.json`, hooks e esqueleto de referência.
- [assets/adr-template.md](assets/adr-template.md): registro de decisões no projeto.

Ler `quality.md` e `style.md` antes de produzir ou revisar código.
O esqueleto em `assets/skeleton` é a referência executável do estilo; regras normativas prevalecem sobre ele.

## Regras PHP clear

- `declare(strict_types=1);` em todo arquivo PHP próprio, inclusive configuração, fixtures e testes.
- Classe concreta é `final` e implementa `NomeInterface` no mesmo namespace; exceções dispensam interface.
- Só `AbstractNome` fica aberta e toda subclasse repete `implements NomeInterface` na declaração.
- Consumidores dependem da interface. Colaboradores entram por promoção de construtor `private`, tipados
  pela interface.
- Criação com regra fica em `NomeFactory` com `create()`; montagem incremental usa builder fluente com `build()`.
- Cada falha tem exceção final própria no namespace da camada; mensagem pública é chave traduzível.
- Array público sempre com PHPDoc genérico ou shape preciso; `@throws` declara toda exceção verificada propagada.
- Nenhum service locator, global mutável, estático com estado ou `new` de colaborador dentro de regra de negócio.
- Sintaxe limitada ao PHP 8.0; código precisa passar sem aviso em todas as versões de 8.0 a 8.5.
- Pint é o único formatter: estrito em projeto novo; em andamento, arquivo tocado fica no padrão.
- Factory, builder, proxy, pipeline e hierarquia só com requisito atual citável; camada de repasse é removida.
