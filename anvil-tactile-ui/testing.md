# Validação de UI

Vitest e Testing Library cobrem lógica e comportamento acessível de componente; Storybook documenta e testa
estados visuais; Playwright cobre fluxos de browser real, incluindo navegação, foco, hydration e acessibilidade
automática via `@axe-core/playwright`. Não instalar uma ferramenta adicional só para repetir uma asserção já
coberta por outra camada.

## Storybook

Todo componente reutilizável (primitive, composite ou domain) tem story. Storybook não é catálogo visual passivo:
usar controls, interaction tests, documentação e testes de acessibilidade embutidos.

Cobertura mínima por componente:

- Um primitive com variantes (`Button`, por exemplo) documenta cada `variant`/`size`/`tone` combinada com os
  estados aplicáveis (`default`, `hover`, `active`, `focus-visible`, `disabled`, `loading`).
- Um domain component com estado de domínio (`ServiceRow`, por exemplo) documenta cada valor relevante do status
  (`healthy`, `warning`, `critical`, `offline`) mais `loading`.
- Todo componente com estado assíncrono documenta `loading`, `empty`, `error` e `loaded` como stories
  independentes, não como variações escondidas dentro de um único exemplo.

## Testes de comportamento

- Testar pelo role/nome acessível e efeito observável, sem acoplar a componente privado ou árvore interna de
  implementação.
- Cobrir loading, sucesso, falha sanitizada, timeout e cancelamento durante uma operação assíncrona.
- Simular resposta fora de ordem e troca de contexto (ambiente/tenant/filtro): estado antigo não pode
  contaminar a tela ou o cache atuais.
- Cobrir dupla submissão, rollback otimista e reconciliação quando o componente implementa atualização otimista.
- Teclado e gestão de foco (ordem de tabulação, retorno de foco em modal, ativação por `Enter`/`Espaço`) têm
  teste real; análise automática de acessibilidade é complemento, não substituto.
- Strings especiais e conteúdo digitado pelo usuário permanecem texto; nunca são interpretados como HTML ou
  chave de tradução.
- Interceptar HTTP com MSW (ou equivalente) para testar o parsing do client real; não mockar o próprio parser
  que precisa ser validado.
- Tempo controlado para debounce, retry e animação temporizada; sem espera arbitrária (`sleep`) para sincronizar
  asserção com efeito assíncrono.

## Playwright e acessibilidade

Fluxos críticos (navegação principal, ação primária de cada página densa, fluxo de confirmação/destrutivo) são
cobertos por Playwright contra build de produção. `@axe-core/playwright` roda nesses fluxos e reporta violações;
ausência de violação automática não é aprovação de acessibilidade — combinar com navegação real por teclado e
leitor de tela em pelo menos os fluxos críticos, conforme [responsive-accessibility.md](responsive-accessibility.md).
Testar também mobile web, texto ampliado e tradução longa nos fluxos críticos quando o produto suporta i18n.

## Critério de aprovação

Ferramenta ausente, teste não executado ou etapa pulada é resultado não verificado, nunca aprovação — mesma
regra de [quality.md](quality.md). Rodar `npm exec -- vitest run`, `npm exec -- storybook build --test` e
`npm exec -- playwright test` como etapas distintas; nenhuma substitui a outra.

## Fontes

- [Storybook — releases e testes](https://storybook.js.org/docs/releases).
- [Testing Library](https://testing-library.com/docs/queries/about/#priority).
- [Playwright — acessibilidade](https://playwright.dev/docs/accessibility-testing).
