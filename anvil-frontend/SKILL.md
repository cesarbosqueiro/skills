---
name: anvil-frontend
description: >-
  Construir aplicações web com React, Next.js ou Vite, Tailwind, componentes acessíveis, ORM no servidor e ADRs.
---

# Front-end web orientado a contratos


Use para criar ou evoluir a aplicação web completa: rotas, renderização, UI, dados e entrega.
O foco é composição de produto web; não é uma skill genérica de biblioteca TypeScript nem de app nativo.
Pacote independente, com padrões locais e sem necessidade de carregar outra skill.

## Fluxo

1. Ler [quality.md](quality.md), [architecture.md](architecture.md) e as decisões existentes.
2. Registrar ADRs de renderização/roteamento, UI, dados/ORM, identidade, contratos, testes e deploy.
3. Escolher Next.js App Router para SSR/SEO ou Vite para SPA com backend separado, conforme requisitos.
4. Implementar uma fatia com schema runtime, estados completos, autorização no servidor e teste de comportamento.
5. Validar [testing.md](testing.md), build de produção, acessibilidade e decisões antes da entrega.

UI nova usa Tailwind CSS com tokens e shadcn/ui; escolher uma família coerente de primitives acessíveis.
Não usar CSS puro por tela, componentes gigantes, any, acesso SQL no cliente ou templates com decisões implícitas.
shadcn/ui copiado para o projeto é código sob manutenção do projeto, sujeito aos mesmos limites e revisão.
Não instalar todas as bibliotecas candidatas; adotar apenas a capacidade necessária e registrar a decisão.

## Build de produção com REA

Antes da entrega, inspecionar o diretório de build com `analyze_javascript_application`:

- Nenhum source map público sem decisão em ADR, nenhum segredo, endpoint interno ou módulo de servidor no cliente.
- Rotas e imports observados batem com a arquitetura declarada.

Requer o servidor MCP `rea` (pacote `rea-agents`). Ausente: rodar
`npx -y rea-agents@latest doctor --client <claude_code|codex> --json` e registrar a inspeção como não executada;
não alterar a configuração do agente sem plano e aprovação. Cada conclusão cita o Evidence ID retornado.
