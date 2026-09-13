# Catálogo de componentes

Padrões de estrutura, API, estados e variantes por família de componente. Cada entrada é um padrão a adaptar ao
domínio real do produto, não um nome de componente a copiar literalmente; siga o fluxo de não duplicação de
[architecture.md](architecture.md) antes de criar qualquer um destes. Forms, overlays (modal/drawer/toast) e
estados de carregamento/vazio/erro estão em [states-and-feedback.md](states-and-feedback.md).

## App shell e navegação

`AppShell` compõe `Sidebar` + `Topbar` + `MainContent` num grid de duas colunas (sidebar fixa entre 240–260px,
topbar fixa entre 72–76px, conteúdo fluido com largura máxima de referência ~1800px). Layout puro: não decide
autorização de rota nem busca dado.

`Sidebar` é sticky de altura de viewport e se compõe de `SidebarHeader` (marca/produto), `SidebarWorkspace`
(contexto atual — workspace, projeto, ambiente), `SidebarGroup` + `SidebarItem` (navegação, com `icon`, `badge`
numérico opcional e estado `active`) e `SidebarFooter` (informação secundária persistente, como saúde do
sistema). Nunca repetir o markup completo de um item de menu; um único `SidebarItem` parametrizado cobre todos.
Responsivo: >1180px mostra ícone+label+badge; entre 820–1180px comprime para só ícone com tooltip; <820px vira
drawer/overlay controlado pela topbar — ver [responsive-accessibility.md](responsive-accessibility.md).

`Topbar` é sticky e se compõe de `Breadcrumb`, `CommandMenuTrigger` (abre a command palette, exibe atalho),
`NotificationButton`, ações secundárias, uma `PrimaryAction` (CTA principal da página) e `UserMenu`. No máximo
uma ação primária por topbar.

`CommandMenu` é a busca de comando central do produto: `CommandInput`, `CommandGroup`, `CommandItem` (label,
description opcional, icon, shortcut opcional, keywords de busca), `CommandEmpty`. Abre por atalho global
(`⌘K`/`Ctrl K`) e pelo `CommandMenuTrigger`; suporta seta para cima/baixo, `Enter` e `Escape`. Ver
[interaction-and-motion.md](interaction-and-motion.md) para atalhos e [responsive-accessibility.md](responsive-accessibility.md)
para foco/anúncio.

`PageHeader` centraliza título, descrição e ações de página (`actions` como slot, por exemplo um seletor de
ambiente ou uma ação primária); nenhuma página recria esse cabeçalho manualmente.

`EnvironmentSwitch`/`EnvironmentSelector` é o padrão de seleção de contexto operacional (ambiente, workspace,
tenant) quando o produto tem mais de um. O valor selecionado tem affordance própria (contraste, ícone, posição),
nunca só cor — importante quando um dos valores representa produção ou outro contexto de alto risco.

## Dados agregados e painéis

`DashboardGrid`/`PanelGrid` organiza os blocos de uma página densa em grid responsivo; não usar números mágicos
de coluna espalhados — a grade é um componente de layout com breakpoints próprios.

`MetricCard` exibe um indicador agregado: `label`, `value`, `trend` opcional (`direction`, `value`, `label`,
`sentiment`), children opcional para um gráfico de apoio (sparkline). Variantes de tom: `neutral`, `success`,
`warning`, `danger`. Estados: `loading`, `loaded`, `error`, `unavailable`. Nunca renderizar `"undefined"` ou
`"NaN"` — um valor ausente é estado `unavailable`, não um valor formatado errado.

`Panel` é o contêiner central de conteúdo agrupado: `PanelHeader` (`title`, `description` opcional, `actions`
slot) + `PanelContent`. Variantes: `default`, `interactive`, `elevated`, `inset`, `danger`. Toda seção de
dashboard é um `Panel`, nunca um `<div>` estilizado ad hoc.

Sparkline simples usa SVG/CSS leve; gráfico complexo usa biblioteca consolidada. Todo gráfico tem tooltip, label,
unidade, período, texto alternativo para leitor de tela, estado de vazio e de loading — gráfico nunca é só
decoração; um gráfico sem dado real por trás não é aceitável nesta linguagem.

## Listas e dados tabulares

Modelar a entidade como dado tipado e renderizar por composição — nunca copiar o HTML de uma linha múltiplas
vezes. Padrão: `<EntityList items={items} />` renderiza `<EntityRow item={item} />` para cada item, e a row se
decompõe em subcomponentes reutilizáveis (`EntityIcon`, `EntityIdentity`, `StatusIndicator`, valores
secundários, `RowAction`).

`DataTable` cobre tabela com necessidade real de ordenação, filtro, paginação ou seleção — ver TanStack Table em
[quality.md](quality.md). Compõe `TableToolbar`, `TableFilter`, `TableSearch`, `TablePagination`,
`TableColumnVisibility`, `TableRowActions`, `BulkActions`. Estados obrigatórios: `loading`, `empty`, `error`,
`loaded`, `filtered-empty` (resultado vazio por causa de filtro ativo é uma mensagem diferente de "não existe
nenhum item").

`ActivityFeed`/`Timeline` renderiza uma lista de eventos ordenados no tempo: cada `ActivityItem` tem tipo, título,
descrição opcional, timestamp (objeto de data real, nunca string já formatada pelo backend quando o produto
precisa de i18n), autor opcional e metadados. Progressive disclosure: resumo na lista, detalhe sob demanda — ver
[states-and-feedback.md](states-and-feedback.md).

## Status e indicadores

`StatusIndicator`/`HealthIndicator` centraliza a semântica de estado do produto num único ponto — nunca
espalhar `status === "healthy" ? "text-green-500" : ...` pelo código. Definir o tipo de status como union
literal (`"healthy" | "warning" | "critical" | "offline" | "unknown"`) e um mapa único de configuração visual por
valor; o componente sempre combina cor, ícone/forma e texto — nunca só cor.

## Workflows e operações de longa duração

Operações com múltiplas etapas visíveis (deploy, migração, provisionamento, processamento em lote) seguem um
padrão de diálogo com estado de progresso: `StatusWorkflowDialog` mostra contexto completo antes de confirmar
(ambiente, alvo, ação, estratégia, impacto esperado, avisos), e após confirmar transiciona por etapas nomeadas
(`idle → validating → running → finishing → completed`, com ramo de falha `running → failed → recovering →
recovered`). O componente visual suporta todos os estados da máquina, não só o caminho feliz. Ambiente de alto
risco (produção ou equivalente) é visualmente distinguível no próprio diálogo, não só no título da página; ver
confirmação em [states-and-feedback.md](states-and-feedback.md).

`ProgressQueue`/`JobQueue` mostra itens em processamento com progresso individual: nome, contagem
executando/aguardando, barra de progresso, ações (`pausar/retomar`, `repetir`, `cancelar`, `inspecionar`). Toda
ação de controle dá feedback imediato — ver [interaction-and-motion.md](interaction-and-motion.md).

## Console operacional

`Console` é o padrão para logs/comandos simulados ou reais dentro do produto: `ConsoleTabs` (múltiplas fontes —
terminal, logs, eventos, auditoria), `ConsoleToolbar` (ações como limpar, executar verificação), `ConsoleOutput`
com `ConsoleLine` por entrada. `ConsoleLine` recebe um `tone` tipado (`default`, `muted`, `success`, `warning`,
`danger`, `info`) — nunca HTML arbitrário para colorir log; log é dado estruturado, não markup livre.

## Fontes

- [TanStack Table v9](https://tanstack.com/blog/announcing-tanstack-table-v9).
- [WAI-ARIA — Combobox/Listbox (base do command menu)](https://www.w3.org/WAI/ARIA/apg/patterns/combobox/).
