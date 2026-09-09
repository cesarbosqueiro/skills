---
name: anvil-screen-design
description: >-
  Projetar telas web/mobile com fluxos, tokens, componentes, acessibilidade, estados e decisões em ADRs.
---

# Design de telas implementáveis


Use para desenhar fluxos e telas, revisar interface ou entregar especificação visual e protótipo.
Foco em interação, linguagem visual e handoff; backend só entra como contrato necessário à interface.
Não depende de ferramenta conectada nem de outra skill. Figma é opção quando disponível; não fingir ter criado um
arquivo.

## Fluxo

1. Ler [quality.md](quality.md), brief, tokens existentes e [design-contract.md](design-contract.md).
2. Identificar público, tarefa principal, plataforma, conteúdo e restrições; resolver lacunas que mudam o desenho.
3. Definir fluxo e estados antes da tela final; comparar alternativas reais quando houver decisão relevante.
4. Registrar decisões de navegação, hierarquia, componentes, tokens e acessibilidade em ADRs.
5. Produzir tela/protótipo no meio solicitado e [assets/screen-spec.md](assets/screen-spec.md) para handoff.
6. Verificar teclado/leitor de tela quando houver implementação e registrar limites quando houver apenas arte visual.

Não inventar marca, personas, métricas, depoimentos ou dados reais. Conteúdo fictício fica identificado na
especificação.
Protótipo web usa TypeScript, Tailwind e componentes acessíveis; mobile usa componentes e styling compatíveis com Expo.
Nenhum CSS puro por tela. Banco só quando a entrega incluir persistência funcional; nesse caso, ORM e ADR são
obrigatórios.
