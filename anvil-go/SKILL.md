---
name: anvil-go
description: >-
  Engenharia Go estável atual para serviços, bibliotecas e domínio; use ao escrever, revisar ou refatorar Go.
---

# Go sênior

Usar Go estável atual em projetos novos, com toolchain e mínimo de compatibilidade explícitos.
Aplicar funções, composição, interfaces estruturais e erros nativos conforme a necessidade do domínio.

## Leitura por demanda

- [quality.md](quality.md): ferramentas, versões e limites.
- [architecture.md](architecture.md): interfaces, erros e concorrência.
- [types.md](types.md): zero values, ownership e parsing.
- [testing.md](testing.md): fakes, cancelamento e integração.

Ler `quality.md` antes de produzir ou revisar código.

## Regras Go

- Ler a release estável oficial na execução da tarefa; fixar o toolchain resolvido no projeto e no CI.
- Não elevar o mínimo de biblioteca existente como efeito colateral de um lint; planejar a migração explicitamente.
- Nomes declarativos também em receivers e generics: `repository`, `requestContext`, `TEntity`, `testContext`.
- Não exigir receivers de uma letra nem comentários de documentação redundantes para satisfazer um linter.
- Funções puras podem ser funções de pacote. Não simular classes, herança ou containers de DI.
- Interfaces descrevem uma capacidade coesa do consumidor; aceitar concreto quando ele já for o contrato adequado.
- Contexto de cancelamento é primeiro parâmetro de IO; nunca guardar contexto de requisição em serviço duradouro.
- Toda goroutine tem dono, limite, cancelamento e coleta de término/erro; nenhum trabalho abandonado.
- Erros têm um significado por contrato, conforme architecture.md; nunca descartar retorno falível silenciosamente.
- Nenhum estado global mutável de negócio. Sentinelas de erro são exceção de representação, nunca reatribuídas.
