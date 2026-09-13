# ADR 0002: criar anvil-tactile-ui como skill independente de design/engenharia de UI

- Estado: aceito por delegação para criação da skill.
- Data: 2026-09-13.
- Responsável pela implementação documental: agente nesta sessão.
- Evidência: pedido do usuário para criar uma skill completa de Front-end Design & UI Engineering, com a
  linguagem visual Tech Tactile / Industrial Developer UI como padrão fixo, seguindo o padrão rígido já usado
  pelas demais skills Anvil (contrato de engenharia, ADRs, referências locais, independência de pacote).
- Escopo da decisão: organização e conteúdo deste pacote; não aceita decisões de produto de projetos futuros que
  venham a usá-lo.

## Contexto

O catálogo já cobre descoberta de produto, composição web full stack (anvil-frontend), contrato geral de
TypeScript/React e design de telas em fluxo (anvil-screen-design), mas nenhum pacote define um design system e
uma linguagem visual completos e operacionais para software técnico/operacional, nem cataloga o padrão de
componentes (primitives/composite/domain/layout) necessário para evitar UI genérica, duplicada ou inconsistente.
O usuário forneceu um protótipo HTML (`bosqro-admin-dashboard.html`) como referência da estética-alvo — dark,
tátil, alta densidade, neo-skeuomorphism sutil — e pediu que a skill fosse agnóstica ao domínio mostrado no
protótipo, absorvendo apenas o padrão visual como default fixo do catálogo, não a marca ou os dados fictícios.

## Alternativas

Estender anvil-screen-design para incluir engenharia de componentes misturaria fluxo de design (entrevista,
handoff, Figma) com o contrato de implementação de um design system fixo, ampliando o escopo do pacote existente
além do que sua descrição promete. Estender anvil-frontend com um capítulo de design system acoplaria composição
full stack (rotas, ORM, server actions) a uma linguagem visual específica, o que impediria reutilizar o design
system em um projeto que não use exatamente essa stack de dados. Criar um pacote novo e independente, no mesmo
padrão dos demais, mantém cada escopo revisável e distribuível isoladamente, ao custo da duplicação intencional
já aceita pelo catálogo (ADR 0001).

## Decisão

Criar `anvil-tactile-ui`: pacote independente com `SKILL.md`, contrato de engenharia local (`quality.md`,
duplicado do contrato comum do catálogo com seção de versões própria do stack de UI), arquitetura de componentes
(`architecture.md`), sistema de tokens agnóstico (`design-tokens.md`), a linguagem visual fixa Tech Tactile
(`visual-language.md`), catálogo de padrões de componente (`component-catalog.md`), estados/feedback/overlays
(`states-and-feedback.md`), motion/microinteração (`interaction-and-motion.md`), responsividade/acessibilidade
(`responsive-accessibility.md`), testes (`testing.md`) e checklist de revisão (`review-checklist.md`), além de
`assets/adr-template.md`, `assets/eslint.config.mjs`, `assets/tsconfig.json`, `assets/tokens.css` e
`assets/component-spec-template.md`.
A skill separa explicitamente princípios universais de UI/engenharia (reutilizáveis fora desta estética) da
linguagem visual Tech Tactile (fixa, não um tema entre opções). Nomes de domínio do protótipo (`core-api`,
`redis`, `bosqro`) não aparecem como exemplo; exemplos usam padrões genéricos de produto operacional.
Referências a outras skills do catálogo (project-discovery, frontend, typescript-react, owasp-web-review) ficam
como texto informativo, sem link relativo entre pacotes, preservando a independência declarada por cada pacote.

## Consequências

Há duplicação intencional do contrato comum de engenharia, como em todo o catálogo; mudanças nesse contrato
precisam revisar também esta cópia. A skill assume que decisões de renderização, roteamento, ORM e autenticação
já foram tomadas por outra frente (por exemplo `anvil-frontend`) e não as substitui. A linguagem visual fixa
reduz ambiguidade e resultado genérico de agente, ao custo de exigir um ADR próprio no projeto-alvo caso um
produto precise de uma estética diferente desta.

## Verificação e revisão

Metadados de `SKILL.md` validados por `quick_validate.py` do skill-creator (ambiente Python isolado com PyYAML).
Links internos Markdown do pacote verificados manualmente contra os arquivos existentes; nenhum link quebrado.
Linhas do contrato comum reproduzido (`quality.md`) mantêm as mesmas violações pontuais de 120 colunas já
presentes nas cópias existentes do catálogo (bloco padrão, não introduzido por este pacote); arquivos de conteúdo
próprio ficam na mesma faixa de excesso ocasional (poucos caracteres) já observada nos demais pacotes do
catálogo em prosa Markdown. `assets/eslint.config.mjs` e `assets/tsconfig.json` são cópias do asset já validado
pela expansão anterior do catálogo (React/TypeScript/ESLint), não uma configuração nova não testada.
Rever esta decisão se o catálogo adotar uma convenção de subpastas (`references/`, `examples/`) diferente da
usada aqui, ou se a linguagem visual fixa precisar de uma segunda variante suportada oficialmente.

## Evidências consultadas

- Leitura de [anvil-frontend](../../anvil-frontend/SKILL.md), [anvil-screen-design](../../anvil-screen-design/SKILL.md),
  [anvil-typescript-react](../../anvil-typescript-react/SKILL.md), [anvil-project-discovery](../../anvil-project-discovery/SKILL.md)
  e seus arquivos de referência, nesta sessão, como modelo de estrutura e de contrato.
- Protótipo local `bosqro-admin-dashboard.html`, fornecido pelo usuário, como referência da linguagem visual-alvo.
- [Next.js — releases](https://nextjs.org/blog), consultado em 2026-09-13: linha 16.3.x em Active LTS.
- [Tailwind CSS v4](https://tailwindcss.com/blog/tailwindcss-v4), consultado em 2026-09-13: estável em 4.3.x.
- [Motion — guia de upgrade](https://motion.dev/docs/react-upgrade-guide), consultado em 2026-09-13: pacote
  `motion` 13.x, sucessor de `framer-motion`.
- [Storybook — releases](https://storybook.js.org/docs/releases), consultado em 2026-09-13: 10.6.0, ESM-only.
- [shadcn/ui — Base UI como default](https://ui.shadcn.com/docs/changelog/2026-07-base-ui-default), consultado
  em 2026-09-13.
- [TanStack Query](https://tanstack.com/query/latest/docs/framework/react/overview) e
  [TanStack Table v9](https://tanstack.com/blog/announcing-tanstack-table-v9), consultados em 2026-09-13.
- [Playwright — acessibilidade](https://playwright.dev/docs/accessibility-testing) e
  [`@axe-core/playwright`](https://www.npmjs.com/package/@axe-core/playwright), consultados em 2026-09-13.
