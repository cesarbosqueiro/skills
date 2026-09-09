# Runtime declarativo

## Protocolo

Definir envelope tipado com requestId, projeção pública, capabilities e UiEffects permitidos.
Validar resposta inteira antes de aplicar qualquer efeito. Efeito desconhecido rejeita o lote, mostra erro seguro e
registra
correlação; não ignorar silenciosamente nem aplicar parcialmente uma sequência que depende de ordem.
Registry mapeia IDs de vocabulário permitido para referências reais; duplicata e referência inexistente são erros.
Nenhum eval, Function, snippet de metadata ou lookup arbitrário de handler.
Destino de navegação tem allowlist de esquema/origem/rota; texto do servidor não vira HTML.

## Forms e Actions

FormDefinition lista campos semânticos, layout e Actions autorizadas pelo servidor.
Frontend gera validação de formato a partir do mesmo contrato versionado; backend sempre revalida.
Form Events explícitos: onLoad, beforeSubmitUI, afterSuccess, afterError, onReset e onDirtyChange.
BeforeSubmitUI não concede permissão nem calcula valor autoritativo. Callback humano segue assinatura tipada.
Definir ordem de eventos, concorrência, cancelamento e tratamento de falha em callback.
Operação substituída não pode aplicar resposta antiga; tenant e identidade delimitam cache e estado.
Proteção de dupla submissão na UI não substitui idempotência no servidor.

## Componentes e layout

Design system pertence ao projeto; Forge UI é um nome possível, não dependência desta skill.
Tokens semânticos, tema validado e boundary de estilo separam editor e preview.
Vocabulário inicial de layout: Page, Section, Grid, Card, Tabs, Field, Action e Toolbar.
Adicionar nó exige parser, renderer e teste; não aceitar CSS livre ou JSX em metadata.
Campos usam mapa tipado de componente por tipo semântico. Grid recebe colunas/filtros declarativos e paginação limitada.
Componentes têm props mínimas, loading/disabled/error quando aplicável e atualizações imutáveis.
Labels e mensagens usam chaves estáveis; texto digitado é dado e sempre escapado.

## Acessibilidade

Alvo WCAG 2.2 AA: HTML semântico, teclado, foco visível, nomes e descrições acessíveis.
Dialogs gerenciam foco e retorno; erros associam campo e mensagem; estado assíncrono relevante é anunciado.
Preview não pode esconder foco ou herdar cores/tipografia incompatíveis do editor.
Validar comportamento no browser; ferramenta automática não substitui navegação por teclado.
