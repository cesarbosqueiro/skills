---
name: anvil-typescript-react
description: >-
  Engenharia TypeScript e React estáveis atuais para aplicações e bibliotecas; use ao implementar ou revisar frontend.
---

# TypeScript e React sênior

Escopo geral de TypeScript/React. Não pressupor compiler de aplicações, Forge UI, IR ou arquitetura de produto.

## Leitura por demanda

- [quality.md](quality.md): versões, lint e limites.
- [architecture.md](architecture.md): fronteiras, estado e efeitos.
- [design-system.md](design-system.md): componentes, acessibilidade e tradução.
- [testing.md](testing.md): testes de comportamento.

Ler `quality.md` antes de produzir ou revisar código.

## Regras TypeScript/React

- Projeto novo usa TypeScript e React estáveis mais recentes, com ferramentas compatíveis e lockfile.
- TypeScript strict, noUncheckedIndexedAccess e exactOptionalPropertyTypes habilitados.
- Entradas externas entram como unknown e passam por validação runtime antes do uso tipado.
- Nenhum any não refinado, cast duplo ou non-null assertion para esconder falta de contrato.
- Componentes funcionais com props explícitas; renderização pura e efeitos somente em handlers/adapters/hooks próprios.
- Props e snapshots não são mutados. Readonly é garantia estática rasa; definir ownership das referências aninhadas.
- Autoridade de permissão e negócio sensível fica no servidor. Cálculo local de apresentação é permitido e não
  autoritativo.
- UI usa chaves de tradução estáveis; texto traduzido não controla fluxo.
- Nomes de hooks, funções, componentes e parâmetros genéricos expressam responsabilidade.
- Acessibilidade de teclado, foco e semântica é parte do contrato do componente.
