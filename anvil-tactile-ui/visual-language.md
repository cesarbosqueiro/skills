# Linguagem visual: Tech Tactile / Industrial Developer UI

Esta é a linguagem visual fixa deste catálogo — não uma entre opções de tema. Ela existe para software
operacional: dashboards, consoles, ferramentas internas, painéis de infraestrutura, produtos voltados a
desenvolvedores e operadores técnicos. Não é o default para landing page, site de marketing ou produto consumer
de baixa densidade; ver "Admin vs. landing page" em [interaction-and-motion.md](interaction-and-motion.md).

## Personalidade

A interface comunica precisão, controle, robustez tecnológica, profundidade, operação, velocidade, qualidade
industrial. Não comunica dashboard Bootstrap, Material UI, template SaaS genérico, cyberpunk exagerado, estética
gamer RGB, glassmorphism excessivo, neon generalizado ou neumorphism datado de 2020. Um agente que gerar uma tela
e não conseguir apontar, elemento a elemento, de onde vem cada decisão visual desta linguagem produziu um
template genérico com uma camada de verniz escuro, não esta linguagem.

## Cor

Base escura com neutros dominantes; laranja é destaque, nunca preenchimento. Distribuição-alvo aproximada: 85%
neutros, 10% cor semântica (sucesso/aviso/perigo/info), 5% accent. Accent marca ação primária, seleção, foco e
ponto de interesse — nunca decoração ambiente espalhada pela tela.

| Token semântico | Valor | Papel |
| --- | --- | --- |
| `--color-background` | `#08090a` | Fundo base da aplicação |
| `--color-background-elevated` | `#0c0e10` | Fundo de sidebar/topbar sobre o base |
| `--color-surface-1` | `#111315` | Superfície de card/painel padrão |
| `--color-surface-2` | `#15181b` | Superfície elevada (hover, item ativo, input) |
| `--color-surface-3` | `#1a1d20` | Superfície mais elevada (popover, dropdown, modal) |
| `--color-text-primary` | `#f0f2f3` | Texto de maior ênfase |
| `--color-text-secondary` | `#8b9298` | Texto de apoio, metadados |
| `--color-text-tertiary` | `#62696f` | Texto terciário, timestamps, placeholders |
| `--color-border` | `rgba(255,255,255,.075)` | Borda padrão entre superfícies |
| `--color-border-strong` | `rgba(255,255,255,.13)` | Borda de controle interativo/hover |
| `--color-accent` | `#ff9f5a` | Ação primária, seleção, foco |
| `--color-accent-highlight` | `#ffc085` | Gradiente/hover do accent |
| `--color-success` | `#69e592` | Estado saudável/concluído |
| `--color-warning` | `#f0c86e` | Estado de atenção |
| `--color-danger` | `#ff706a` | Estado crítico/destrutivo |
| `--color-info` | `#75bfff` | Informação neutra (branch, link técnico) |

Cor nunca é o único portador de status: todo indicador de saúde/estado combina cor com ícone, forma ou texto —
ver `StatusIndicator` em [component-catalog.md](component-catalog.md). Instância pronta destes tokens em
[assets/tokens.css](assets/tokens.css).

## Superfícies e elevação

Profundidade perceptível sem virar neumorphism clássico: gradiente vertical quase imperceptível, borda
translúcida, inner highlight de 1px e sombra externa discreta — nunca sombra pesada em todo elemento da tela.

```css
background: linear-gradient(180deg, var(--color-surface-2), var(--color-surface-1));
border: 1px solid var(--color-border);
box-shadow:
  inset 0 1px 0 rgba(255, 255, 255, .025),
  0 14px 35px rgba(0, 0, 0, .14);
```

Hierarquia de profundidade: background → surface → panel → controle interativo. Cada nível sobe no máximo um
degrau de luminosidade; pular direto do background para um controle interativo quebra a leitura de camadas e
faz a interface parecer achatada apesar dos efeitos visuais.

## Radius

Escala fixa; nunca aplicar `rounded-2xl` (ou raio maior que o previsto) por hábito fora da categoria
correspondente.

| Token | Valor | Uso |
| --- | --- | --- |
| `--radius-xs` | `6px` | Badge, tag, chip |
| `--radius-sm` | `9px` | Controle pequeno, mini-botão |
| `--radius-md` | `12px` | Input, botão, item de menu |
| `--radius-lg` | `16px` | Card |
| `--radius-xl` | `20px` | Painel, modal |
| `--radius-2xl` | `24px` | Superfície de destaque pontual |

## Tipografia

Duas famílias com papéis exclusivos; misturar os papéis (monoespaçado em título de página, sans em hash de
commit) quebra a leitura técnica da interface.

- **Interface** (sans-serif — Inter, Geist ou equivalente): títulos, navegação, labels, descrições, botões,
  células de tabela em texto livre.
- **Technical mono** (Geist Mono, JetBrains Mono, IBM Plex Mono ou equivalente): hash, ID, comando, terminal,
  log, versão semântica, path, trecho de código. Nunca a interface inteira — isso reduz legibilidade em uso
  administrativo prolongado, que é justamente o contexto de uso principal desta linguagem.

Escala tipográfica e peso são tokens (`--font-size-*`, `--font-weight-*`); tracking negativo sutil (`-0.02em` a
`-0.07em`) em títulos grandes reforça a densidade técnica, sem exagero em corpo de texto — tracking negativo em
parágrafo longo prejudica legibilidade.

## Densidade

Alta densidade informacional controlada: otimizar para informação útil por área, não para espaço vazio
decorativo — mas nunca sacrificar legibilidade mínima (contraste, alvo de toque, altura de linha). Tabela, log e
lista longa podem oferecer modo `compact` além do `comfortable`; um dashboard operacional não precisa do respiro
generoso de uma landing page, mas continua sujeito aos mesmos mínimos de acessibilidade.

## Iconografia

Um único conjunto de ícones no produto inteiro (por exemplo, Lucide); misturar conjuntos de ícones quebra a
linguagem tátil ao introduzir pesos de traço e proporções inconsistentes. Tamanhos discretos (`16`, `18`, `20`,
`24`); ícone isolado clicável exige `aria-label` e tooltip — ícone nunca substitui label quando a ação não é
imediatamente óbvia pelo contexto.

## Anti-padrões desta estética

Proibido nesta linguagem, mesmo que tecnicamente funcional: gradiente decorativo em todo elemento; glow em todo
elemento; borda em absolutamente tudo, inclusive onde a superfície já se distingue por cor; sombra pesada
repetida em cada card; laranja como cor de fundo de área grande; ícone com múltiplas cores fora da paleta
semântica; texto monoespaçado em títulos, botões e navegação; radius maior que o previsto para a categoria do
elemento; mistura de dois conjuntos de ícones; card dentro de card dentro de card sem hierarquia de elevação
real por trás.

## Fontes

- [WCAG 2.2 — contraste](https://www.w3.org/TR/WCAG22/#contrast-minimum).
- [Lucide](https://lucide.dev/guide/installation).
