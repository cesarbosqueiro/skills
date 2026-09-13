# Microinterações, affordance e motion

## Princípio

Motion explica estado — ele mostra que algo mudou, está processando, apareceu ou desapareceu. Motion não
decora. Um elemento animado sem relação com uma mudança de estado real é ruído visual, mesmo que fisicamente
agradável isoladamente.

## Affordance

Elemento clicável precisa parecer clicável antes do hover: forma, superfície, borda, ícone, posição, contraste
e label comunicam interatividade sem depender de `cursor: pointer`, que usuário de touch nunca vê. Não depender
só de cor para indicar que algo é interativo.

## Hierarquia de motion

Aproximadamente 70% da interface é estática, 20% responde à ação do usuário (hover, foco, clique), 10% é
motion ambiente/automático (contador atualizando, indicador pulsando por um segundo após mudança real). Nunca
fazer todos os cards flutuarem, todos os ícones pulsarem, o background sempre em movimento, glow em todo
elemento ou scroll com parallax num painel operacional — o produto é ferramenta de trabalho, não vitrine.

## Padrões de microinteração

- **Hover** (~150ms): elemento sobe 2–3px, borda ganha contraste, superfície clareia discretamente.
- **Active/press** (~80–120ms): `scale(.98)`, `translateY(1px)`, redução de sombra — simula pressão física.
- **Focus**: anel de foco visível e de alto contraste; nunca remover `outline` sem substituir por um indicador
  equivalente ou melhor.

## Durações

| Token | Duração | Uso |
| --- | --- | --- |
| `--motion-instant` | 80ms | Feedback de press |
| `--motion-fast` | 120–160ms | Hover, toggle pequeno |
| `--motion-normal` | 180–240ms | Abertura de menu, transição de painel |
| `--motion-slow` | 300–420ms | Modal, drawer, transição de página |

Spring só onde oferece percepção física útil (abrir um drawer, um toggle tátil); nunca em tabela, texto, loading
simples ou menu de uso repetitivo intenso, onde a latência extra do spring atrapalha velocidade operacional.

## Reduced motion

Obrigatório respeitar `@media (prefers-reduced-motion: reduce)`, substituindo transição por mudança instantânea
ou fade curto. Nenhuma informação pode depender de motion para ser compreendida — motion é reforço, nunca o
único canal de um estado.

## Interações com cursor

Efeito de spotlight/glow seguindo o cursor pode existir em cards de destaque pontual e páginas de maior
liberdade visual. Não usar em tabelas grandes, inputs, formulários ou áreas de leitura longa, onde o efeito
compete com a tarefa; o efeito nunca pode prejudicar performance de scroll ou digitação.

## Tactile UI

Componentes de maior peso na decisão do usuário podem comunicar sensação física: toggle, segmented control,
seletor de ambiente, CTA primário, controle de operação sensível. Usar combinação de borda com destaque, sombra
interna, sombra externa, transformação de posição/escala e transição de estado — nunca todos ao mesmo tempo em
todo elemento. Não aplicar efeito tátil pesado em toda linha de tabela, todo texto ou todo container: o efeito
perde significado quando está em tudo.

## Feedback imediato como motion

Toda ação relevante responde no instante do clique (mudança de estado do controle) mesmo antes da resposta do
servidor chegar; ver detalhamento de estados em [states-and-feedback.md](states-and-feedback.md).

## Admin vs. landing page

Landing page aceita mais motion, mais composição artística, mais espaço e storytelling. Admin/console prioriza
informação, previsibilidade, velocidade operacional e consistência, com motion reduzido ao necessário para
explicar estado. Nunca aplicar a linguagem de motion de uma landing page a um software operacional — a mesma
animação que impressiona em uma vitrine atrapalha quem usa a ferramenta oito horas por dia.

## Design interativo sem dark pattern

Recursos que convidam à exploração são bem-vindos: hover contextual, preview, linhas expansíveis, progressive
disclosure, command palette, cards de status interativos, drill-down, ações contextuais, tooltips, drawers de
detalhe. Curiosidade nunca é usada para esconder informação necessária à decisão do usuário.

## Atalhos de teclado

Produto operacional prevê atalhos para ações frequentes (`⌘K`/`Ctrl K` para busca de comando, navegação rápida
entre seções, `R` para atualizar). Atalho nunca conflita com atalho nativo do navegador ou leitor de tela, e
toda ação com atalho tem alternativa visual — atalho é aceleração, nunca o único caminho.

## Fontes

- [MDN — `prefers-reduced-motion`](https://developer.mozilla.org/en-US/docs/Web/CSS/@media/prefers-reduced-motion).
- [Motion — guia de upgrade](https://motion.dev/docs/react-upgrade-guide).
