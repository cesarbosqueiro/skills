---
name: anvil-node-typescript
description: >-
  Engenharia Node.js com TypeScript para serviços HTTP, workers de fila e bibliotecas; use ao implementar ou revisar
  backend Node.
---

# Node.js e TypeScript sênior

Escopo de execução em servidor: processo, fronteiras de IO, HTTP, mensageria, persistência e build.
Não pressupor React, DOM, framework específico, monorepo nem ORM de um produto.

## Leitura por demanda

- [quality.md](quality.md): versões, ferramentas, lint e limites.
- [architecture.md](architecture.md): módulos, HTTP, mensageria e persistência.
- [runtime.md](runtime.md): processo, sinais, concorrência, observabilidade e build.
- [testing.md](testing.md): unidade, integração e contrato de borda.

Ler `quality.md` antes de produzir ou revisar código.

## Regras Node/TypeScript

- Projeto novo usa Node em LTS ativo e TypeScript estável atual, com `engines`, package manager e lockfile fixados.
- TypeScript strict com noUncheckedIndexedAccess e exactOptionalPropertyTypes; builtins importados com prefixo `node:`.
- Configuração de ambiente entra por schema validado no boot; o processo falha antes de abrir porta ou consumir fila.
- Entrada externa de HTTP, fila, banco, arquivo ou subprocesso entra como unknown e é validada antes do uso tipado.
- Nenhum any não refinado, cast duplo, non-null assertion ou supressão de tipo para esconder falta de contrato.
- Erro de domínio tem tipo próprio; a tradução para status, corpo e nack fica em um único handler de borda.
- Toda operação de IO tem timeout, caminho de cancelamento e dono; nenhuma promessa fica sem await ou sem tratamento.
- Processo trata SIGTERM e SIGINT com parada ordenada: recusa nova entrada, drena, fecha recursos e define exit code.
- Log é estruturado e sai por um adapter único; `console` direto existe somente dentro desse adapter.
- Segredo, token e payload integral não aparecem em log, resposta de erro, artefato de build ou imagem.
- Domínio não importa servidor HTTP, ORM, cliente de fila nem `process.env`; essas dependências entram por adapter.
- Nomes de módulos, classes, funções, parâmetros e genéricos expressam responsabilidade, sem abreviação própria.
