# Arquitetura de componentes

## Camadas

Toda unidade visual ou comportamental com identidade própria, reutilização provável, variantes, estado interno,
semântica de domínio, acessibilidade encapsulada ou interação complexa é componente; nenhuma dessas condições
presente é sinal de fragmento local, não de componente novo. Evitar os dois extremos: `<div>` por conceito
(`OrangeText`, `SmallGrayText`, deveria ser `<Text tone="muted" size="sm" />`) e componente hiperespecífico ao
local onde aparece (`DashboardOrangeServiceCard`). O nome do componente é a semântica do conceito, nunca o local
de uso ou a combinação de estilos que ele aplica.

Quatro camadas, dependência em uma única direção — layout e domain podem consumir composite e primitive;
primitive não conhece composite nem domínio; composite não conhece domínio:

- **Primitives**: Button, IconButton, Badge, Text, Heading, Input, Textarea, Select, Checkbox, Radio, Switch,
  Tooltip, Separator, Skeleton, Spinner, Progress, Avatar, StatusDot, Kbd, Surface, Card, ScrollArea. Não
  conhecem regra de domínio, endpoint ou copy de produto; recebem apenas tokens, variantes e conteúdo via props.
- **Composite**: composição de primitives com comportamento de UI reutilizável entre domínios diferentes —
  SearchField, CommandTrigger, EnvironmentSwitch, MetricCard, StatusBadge, PageHeader, PanelHeader, UserMenu,
  FilterBar, EmptyState, ErrorState, ConfirmDialog. Podem manter estado local e lógica de interação; não lógica
  de negócio nem fetch direto.
- **Domain**: representam uma entidade do produto (por exemplo `ServiceCard`, `ServiceRow`, `DeployRow`,
  `JobQueueItem`, `ActivityItem`, `HealthIndicator` num domínio de operação de infraestrutura; o mesmo padrão de
  camada se aplica a qualquer entidade de qualquer produto — pedido, paciente, remessa, ticket). Consomem
  composite e primitive; nunca duplicam um primitive existente sob outro nome.
- **Layout**: estrutura da aplicação — AppShell, Sidebar, Topbar, MainContent, PageContainer, DashboardGrid,
  PanelGrid, SplitPanel, ResponsiveStack. Não contêm regra de negócio nem fetch; recebem conteúdo via
  props/slots/children.

## Fluxo de não duplicação

Antes de criar um componente: (1) existe componente de nome ou função equivalente no projeto? Reusar ou
estender por variante. (2) Um primitive existente compõe o resultado necessário? Compor, sem criar novo
componente. (3) Só então criar um componente novo, documentá-lo com
[assets/component-spec-template.md](assets/component-spec-template.md) e adicionar story
([testing.md](testing.md)). Nunca criar `PrimaryButton`, `OrangeButton` ou `ActionButton` como wrappers triviais
de `Button` com uma prop fixada; `DeployButton` só se justifica como domain component quando encapsula
confirmação, loading e status de deploy que `Button` sozinho não expressa.

## Estrutura de diretórios

Organizar por responsabilidade, não por tipo genérico de arquivo; nenhum `components.tsx`, `helpers.ts` ou
`utils.ts` acumulando responsabilidades não relacionadas entre si:

```text
src/
  app/                      rotas (App Router) ou páginas (Vite)
  components/
    ui/<componente>/        primitives — um diretório por componente, com stories e testes locais
    layout/<componente>/    AppShell, Sidebar, Topbar, PageHeader
    shared/<componente>/    composite reutilizável entre features (MetricCard, CommandMenu, FilterBar)
    domain/<area>/          componentes de entidade, agrupados pela área de produto que representam
  features/<area>/          composição de tela por área de produto, containers de dado
  hooks/                    hooks reutilizáveis entre features
  lib/
    cn.ts                   composição segura de classes (tailwind-merge + clsx)
    formatting/             data, número, dinheiro por locale
    validation/             schemas Zod compartilhados
  styles/
    globals.css             import do framework de utilitários + tokens
    tokens.css              definição de tokens (ver design-tokens.md)
  types/
```

## Fronteira server/client

Server Component por padrão em Next.js App Router; `"use client"` isola a ilha interativa — modal, dropdown,
drag, command palette, animação coordenada, API de browser, estado local interativo — nunca a página inteira só
porque um botão precisa de `onClick`. Autoridade de permissão e regra de negócio sensível fica no servidor;
componente client pode calcular projeção de UX, nunca decide acesso. Roteamento, renderização, ORM, autenticação
e infraestrutura de dados são decisão de arquitetura de aplicação fora do escopo desta skill; esta skill assume
que essa camada já foi decidida e foca no que é construído acima dela.

## Estado

Distinguir estado remoto, estado de formulário e estado de apresentação; não duplicar estado derivável sem
necessidade. Estado local React é o padrão. Context cobre estado contextual delimitado (tema, workspace atual,
usuário autenticado) — não é depósito genérico de tudo que a aplicação conhece. Zustand só entra com dono, escopo
e duração de estado global real (por exemplo seleção multi-tela persistente); nunca como store genérico para
qualquer dado. TanStack Query cobre cache/mutação de servidor no cliente somente quando há necessidade real de
cache, polling, atualização otimista ou sincronização entre componentes independentes; Server Components e
Server Actions resolvem o caso simples sem essa dependência — não introduzir a biblioteca automaticamente.
Operação substituída (nova busca, novo filtro) cancela ou ignora a resposta anterior por identidade da operação;
resposta fora de ordem não pode sobrescrever seleção, filtro ou tenant atual.

## Composição sobre configuração

Preferir variantes tipadas (`variant`, `size`, `tone`) e composição a booleanos visuais acumulados (`orange`,
`big`, `rounded`, `shadow`, `spinner`); API booleana cresce sem limite e permite estado impossível
(`loading={true} disabled={false} spinner={false}` simultâneos sem sentido). Quando um componente acumula
dezenas de props de conteúdo (`title`, `footerLeft`, `footerRight`, `showHeader`, `showActions`...), a
abstração está errada — trocar por composição de subcomponentes (`CardHeader`, `CardContent`, `CardFooter`).
Assinatura pública usa nomes semânticos e tipos exatos; nenhum `any`, cast silencioso ou prop genérica
`data`/`config`/`options` fantasma escondendo um contrato real.

## Fontes

- [React — Server e Client Components](https://react.dev/reference/rsc/server-components).
- [Next.js — App Router](https://nextjs.org/docs/app/getting-started/installation).
- [TanStack Query](https://tanstack.com/query/latest/docs/framework/react/overview).
