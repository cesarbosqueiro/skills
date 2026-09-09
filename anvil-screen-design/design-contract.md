# Contrato de tela

## Estrutura e conteúdo

Definir objetivo da tela, ator, ponto de entrada, ação principal, saída e recuperação de erro.
Desenhar fluxo com sucesso, espera, vazio, falha, bloqueio por permissão e interrupção quando aplicáveis.
Selecionar conteúdo realista em tamanho e formato; não construir layout que só suporta títulos curtos fictícios.
Hierarquia visual precisa refletir prioridade da tarefa; evitar múltiplas ações primárias concorrentes.
A ação destrutiva tem consequência e recuperação explícitas; confirmação existe quando o risco da operação justifica.

## Sistema visual

Figma com Auto Layout, componentes/variantes e variables é o default de arquivo editável quando a ferramenta está
disponível.
Sem ferramenta de design, entregar especificação local e protótipo no stack solicitado, sem alegar sincronização com
Figma.
Design system existente prevalece. Na ausência, definir tokens de cor semântica, tipografia, espaçamento, raio e
elevação.
Mapear tokens para Tailwind/shadcn no web ou para sistema nativo compatível no mobile; não transportar HTML/ARIA para
RN.
Usar componentes existentes antes de criar novos; variantes são estados válidos, não combinações ilimitadas de
booleanos.
Definir densidade e breakpoints pelo conteúdo; testar largura mínima, zoom, overflow, textos longos e orientação
suportada.
Dark mode, RTL e animação só entram quando há suporte decidido; movimento respeita preferência de redução.
Não tratar código de biblioteca copiado como isento de manutenção nem como licença para inserir comentários autorais.

## Acessibilidade

Alvo web WCAG 2.2 AA: semântica, contraste, foco visível, teclado, reflow e mensagens associadas ao controle.
Não comunicar estado só por cor; ícone isolado precisa de nome acessível e interação previsível.
Modal define entrada, contenção quando pertinente e retorno de foco; formulário define ajuda e localização do erro.
Mobile usa papéis e estados nativos, VoiceOver/TalkBack, fontes dinâmicas e alvos de toque adequados à plataforma.
Contraste de texto, controles e foco deve ser medido; uma imagem bonita não comprova navegação acessível.

## Handoff verificável

Entregar inventário de telas/componentes, tokens, variantes, fluxo, conteúdo, estados e comportamento responsivo.
Cada decisão significativa aponta a ADR e requisito; documentar limitações e o que ainda depende de confirmação.
Quando houver protótipo funcional, aplicar lint, typecheck e testes das interações implementadas.
Quando houver só design estático, registrar exatamente quais verificações visuais foram feitas e quais não são
possíveis.

## Fontes

- [WCAG 2.2](https://www.w3.org/TR/WCAG22/).
- [shadcn/ui](https://ui.shadcn.com/docs).
- [React Native accessibility](https://reactnative.dev/docs/accessibility).
- [Figma Auto Layout](https://help.figma.com/hc/en-us/articles/360040451373-Guide-to-auto-layout).
