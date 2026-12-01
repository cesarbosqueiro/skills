# ADR 0010: Pint estrito e padrão clear no anvil-laravel

- Estado: aceito por delegação do usuário.
- Data: 2026-12-01.
- Responsável pela implementação documental: agente nesta sessão.
- Evidência: pedido para regras explícitas de ferramentas de qualidade nas skills PHP e Laravel, começando pelo
  Pint (estrito em projeto novo, tolerante em projeto em andamento), e para levar o padrão de `anvil-php-clear`
  ao `anvil-laravel` sem complexidade desnecessária.
- Escopo: `anvil-laravel`, `anvil-php-clear`, `anvil-php`, `anvil-php-74` e `anvil-php-80`.

## Contexto

As skills PHP usavam PHP CS Fixer e o Laravel citava Pint sem regime de adoção. `anvil-laravel` tratava interface
como ferramenta pontual, enquanto o padrão clear exige contrato por interface. Faltava um critério que impedisse
o padrão clear de virar cerimônia: factory sem regra, camada de repasse e abstração para o futuro.

## Decisão

- Pint é o único formatter em todas as skills PHP. Regime declarado em toda tarefa: projeto novo é estrito
  (`pint --test` no repositório inteiro reprova); em andamento, mantém o formatter existente, formata o arquivo
  tocado e adota Pint só em mudança dedicada `style:` registrada em `.git-blame-ignore-revs`.
- Presets: `laravel` no Laravel, `psr12` no clear, no 8.0 e no 7.4, `per` no PHP 8.4+. `per` é proibido em 7.4.
- `anvil-laravel` passa a `clear-design.md`: interface para Action, serviço, gateway, factory com regra e regra de
  domínio; DTO, value object, enum, exceção e artefatos do framework ficam sem interface.
- Camadas no Laravel: Pint, PHPCS sem `PSR12` (formato é do Pint), Larastan max com strict-rules, PHPMD, Pest
  arch e cobertura de 99%. No clear, PHP CS Fixer foi substituído por Pint com as mesmas regras.
- Seção de proporcionalidade no Laravel e no clear: abstração além da interface só com requisito atual citável.

## Alternativas

- Manter PHP CS Fixer no clear: Pint usa o mesmo motor, mas dois formatters no catálogo contrariam o pedido.
- Interface em toda classe também no Laravel: dobraria arquivos de DTO, Model e artefatos do framework sem ganho.
- Acessor por colaborador no Laravel: `private readonly` torna o acessor redundante; ficou só no clear 8.0.

## Consequências

- Pint 1.32.3 exige PHP 8.3+; alvos 7.4 e 8.0 rodam Pint em runtime de ferramentas separado.
- `static fn` não é exigido no Laravel: Pest, `state()` de factory e macros fazem bind da closure.
- Interface por Action, ordem de membros e proporcionalidade continuam em revisão manual.

## Verificação

- Laravel 13.45.0 novo em PHP 8.4: Pint, script de comentários, PHPCS, Larastan 3.15.0 max, PHPMD, Pest 5.3.7 com
  arch e cobertura 100% (PCOV em `php:8.4-cli`) aprovados após o bootstrap estrito. Pint e PHPCS convergem.
- Negativos: Facade em Action e `env()` em `app` reprovados pelo arch; cobertura de 60% reprovada pelo gate;
  `static fn` em `state()` de factory quebrou em runtime e virou regra.
- Esqueleto clear com Pint: pint, comments, phpcs, compat, phpmd, phpstan, psalm, phpunit e insights aprovados.
  Fixture com `==`, `!$x`, `array()` e sem `declare` reprovada por `pint --test`.
- `pint.json` de `anvil-php`, `-80` e `-74` executados; saída `psr12` aprovada por `php -l` em `php:7.4-cli`.
- `--diff=main` e `--dirty` verificados em repositório Git temporário.
