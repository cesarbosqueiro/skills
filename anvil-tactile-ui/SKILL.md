---
name: anvil-tactile-ui
description: >-
  Projetar e construir UI web com a linguagem Tech Tactile / Industrial Developer UI: tokens, componentes, motion,
  densidade operacional e acessibilidade.
---

# UI técnica tátil (Tech Tactile / Industrial Developer UI)

Use para desenhar, implementar, revisar ou evoluir interfaces web de produto operacional: dashboards, consoles,
ferramentas internas e painéis administrativos. O foco é o sistema de design e a engenharia de componentes que o
implementa; não cobre entrevista de produto, arquitetura de renderização/dados nem revisão de segurança.
Pacote independente, com padrões locais e sem necessidade de carregar outra skill. No mesmo catálogo, descoberta
de produto, roteamento/renderização/ORM e revisão de segurança são escopos de pacotes irmãos (project-discovery,
frontend, typescript-react, owasp-web-review); esta skill não redefine essas decisões, só assume que existem
quando o projeto também as tiver.

A linguagem visual descrita aqui é o padrão fixo de design deste catálogo: **não é um tema entre opções**, é o
design system que qualquer novo projeto usando esta skill adota por default. Ela é separada em duas camadas:
princípios universais de UI/UX e engenharia de componentes — reutilizáveis mesmo fora desta estética — e a
linguagem visual Tech Tactile em si — tokens, superfícies, radius, tipografia, motion, fixos. Nomes de domínio
usados como exemplo (`ServiceRow`, `DeployDialog`, `core-api`) ilustram um padrão de produto operacional; não são
requisito de nenhum produto específico e não devem ser copiados literalmente para um domínio diferente.

## Fluxo

1. Ler [quality.md](quality.md) e as decisões/tokens já existentes no projeto-alvo antes de desenhar ou codificar.
2. Ler [design-tokens.md](design-tokens.md) e [visual-language.md](visual-language.md) para herdar ou instanciar
   o sistema de tokens; nunca escrever valor visual (`#0c0e10`, `20px`, `240ms`) direto em um componente.
3. Ler [architecture.md](architecture.md) para decidir a camada do componente (primitive/composite/domain/layout),
   a fronteira server/client e a estrutura de diretórios antes de escrever código.
4. Antes de criar qualquer componente, seguir o fluxo de não duplicação: existe componente ou variante
   equivalente no projeto? Um primitive existente resolve por composição? Só então criar um componente novo.
5. Ler [component-catalog.md](component-catalog.md) para o padrão de estrutura, API, estados e variantes do tipo
   de componente envolvido (shell, navegação, dados agregados, listas/tabelas, status, workflows, console).
6. Ler [states-and-feedback.md](states-and-feedback.md) para loading/vazio/erro/sucesso/otimista/confirmação e
   [interaction-and-motion.md](interaction-and-motion.md) para affordance, microinteração, motion e densidade.
7. Ler [responsive-accessibility.md](responsive-accessibility.md) e validar teclado, foco, contraste, breakpoints
   e comportamento em telas estreitas antes de considerar a interação completa.
8. Documentar componente novo com [assets/component-spec-template.md](assets/component-spec-template.md), cobrir
   com [testing.md](testing.md) e registrar decisão relevante em ADR ([assets/adr-template.md](assets/adr-template.md)).
9. Antes de considerar a tela pronta, percorrer [review-checklist.md](review-checklist.md) por completo.

## Regras que não têm exceção

Não gerar interface com aparência padrão de Material UI, template SaaS genérico ou shadcn/ui fora da caixa: todo
primitive importado — de shadcn/ui ou outra fonte — é código do projeto, adaptado aos tokens deste sistema antes
de compor qualquer tela, e sujeito às mesmas regras de tamanho e revisão do restante do código.
Não duplicar componente, token ou variante já existente; não criar componente hiperespecífico de uma tela quando
o conceito é reutilizável (`DashboardOrangeServiceCard` é defeito; `ServiceCard` recebendo dado e status de
domínio é o padrão correto).
Todo componente que pode estar carregando, vazio, com erro ou com sucesso declara os quatro estados aplicáveis;
UI sem esses estados é entrega incompleta, não um recorte aceitável de escopo.
Motion explica estado, nunca decora; toda animação respeita `prefers-reduced-motion` sem exceção.
Cor nunca é o único portador de significado de status; toda tela tem no máximo uma ação primária óbvia.
Não inventar marca, persona, métrica ou dado real de um produto ao ilustrar exemplos desta skill; conteúdo de
exemplo é sempre identificável como ilustrativo.
