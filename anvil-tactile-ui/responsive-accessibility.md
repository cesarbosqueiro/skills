# Responsividade e acessibilidade

## Responsividade

Desktop-first não significa desktop-only: todo componente e toda tela têm comportamento definido em telas
estreitas, não apenas no viewport de referência. Definir densidade e breakpoints pelo conteúdo real da tela, não
só pela largura de dispositivos específicos; usar container queries para componentes cujo comportamento depende
do espaço disponível localmente, não do viewport inteiro.

Faixas de referência para um app shell denso:

- `>1180px`: sidebar completa (ícone + label + badge), grid de métricas em 4 colunas.
- `820–1180px`: sidebar compacta (só ícone, com tooltip), grid de métricas em 2 colunas.
- `<820px`: sidebar vira drawer/overlay controlado pela topbar; grids em coluna única ou duas.
- `<560px`: cards e listas em coluna única; ações secundárias da topbar se escondem atrás de um menu; tabela
  reduz colunas visíveis, priorizando identidade e status.

Nunca simplesmente aplicar `display:none` a uma navegação inteira sem oferecer uma alternativa de acesso —
sidebar oculta em mobile precisa de um gatilho equivalente (menu na topbar) para todo item que ela continha.
Testar largura mínima, zoom até 200%, reflow, texto ampliado e orientação suportada; um layout que só funciona
com títulos curtos fictícios de teste não está pronto.

## Acessibilidade: contrato

Alvo WCAG 2.2 AA em toda tela: semântica HTML correta, contraste medido (não estimado visualmente), foco
visível, navegação por teclado completa, mensagens de erro associadas ao controle, reflow sem perda de conteúdo
ou funcionalidade. Preferir elemento HTML nativo (`button`, `a`, `dialog`, `table`) a `div` com `onClick`; ARIA
complementa semântica ausente, nunca substitui interação nativa que falta.

- Todo componente interativo suporta teclado, `:focus-visible` e nome acessível; não remover outline sem
  substituir por indicador equivalente ou melhor.
- Ícone isolado clicável tem `aria-label` e/ou tooltip; cor nunca é o único portador de significado de status.
- Modal/dialog gerencia foco inicial, contenção de foco quando modal, fechamento por `Escape` e retorno de foco
  ao elemento que o abriu.
- Formulário associa erro ao campo (`aria-describedby` ou equivalente) e garante que atualizações relevantes
  sejam anunciadas a tecnologia assistiva sem gerar ruído excessivo.
- Alvo de toque mínimo adequado (~44×44px) em qualquer controle acionável, inclusive em densidade `compact`.
- Command palette segue o padrão ARIA de combobox/listbox: navegação por seta, `Enter` para selecionar,
  `Escape` para fechar, item ativo anunciado.

## Teclado primeiro

Aplicações operacionais priorizam velocidade para usuário avançado: prever atalhos de navegação e ação
frequentes (ver [interaction-and-motion.md](interaction-and-motion.md)). Nenhum atalho pode ser o único caminho
para uma função — sempre existe equivalente por clique/toque e leitor de tela.

## Verificação

Contraste de texto, de controle e de indicador de foco é medido, não estimado por olho; uma tela visualmente
elegante não comprova navegação acessível. Ausência de alertas em ferramenta automática (axe, lint) não prova
conformidade — combinar teste automático com navegação real por teclado e revisão semântica manual, conforme
[testing.md](testing.md). Ausência de plugin de lint JSX de acessibilidade mantido para a versão atual do ESLint
(ver [quality.md](quality.md)) é registrada como lacuna explícita, não silenciada.

## Fontes

- [WCAG 2.2](https://www.w3.org/TR/WCAG22/).
- [WAI-ARIA Authoring Practices](https://www.w3.org/WAI/ARIA/apg/).
- [Playwright — teste de acessibilidade](https://playwright.dev/docs/accessibility-testing).
