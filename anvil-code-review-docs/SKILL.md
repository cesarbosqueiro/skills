---
name: anvil-code-review-docs
description: >-
  Gerar documentação de entrega do cartão Jira (bugfix, feature, hotfix, refactor) a partir de Jira, MR e diff.
---

# Documentação de entrega do cartão

$ARGUMENTS

Use para gerar o documento de code review que acompanha a entrega de um cartão Jira.
O documento descreve escopo concluído: o que mudou, onde e qual o impacto, sem avisos ou pendências.
Executar na raiz do projeto-alvo; todos os caminhos citados são relativos a ela.
Pacote independente; usa apenas os scripts `.windsurf/skills/` do projeto-alvo.

## Fluxo

1. Ler [quality.md](quality.md) e [inputs.md](inputs.md).
2. Derivar o cartão da branch atual; perguntar apenas tipo, repositório do Maker e MR ausentes em `$ARGUMENTS`.
3. Coletar cartão Jira, MR do GitLab e diff da branch conforme [inputs.md](inputs.md).
4. Validar o escopo com [scope-check.md](scope-check.md) antes de escrever qualquer arquivo.
5. Havendo pendência, listar ao usuário e perguntar se corrige antes ou segue com a documentação.
6. Preencher o template do tipo e salvar em `reviews/to-code-review-<CARTAO>.md`.
7. Responder com o caminho do arquivo e um resumo de uma linha.

## Identificadores

Sempre neste formato, com os três itens clicáveis e nada após os links:

```markdown
* **Cartão do JIRA:** [#IPTEC-12789-MASTER#](https://ixcsoft.atlassian.net/browse/IPTEC-12789)
* **Repositório do Maker:** [QPIRDCIMF](https://maker.ixcsoft.com.br/app/adm?projeto=5&repositorio=QPIRDCIMF)
* **Merge Request:** [!24626](https://gitlab.ixcsoft.com.br/geral/base-estrutura-5/-/merge_requests/24626)
```

Regras de montagem de cada link em [inputs.md](inputs.md#identificadores).

## Templates

- [assets/bugfix.md](assets/bugfix.md): problema, replicação, causa raiz, solução, impacto e QA.
- [assets/feature.md](assets/feature.md): objetivo, requisitos, solução técnica, impacto e casos de uso.
- [assets/hotfix.md](assets/hotfix.md): problema, solução, riscos e validação rápida.
- [assets/refactor.md](assets/refactor.md): o que mudou, motivação, impacto e garantia de regressão.

Os templates seguem `.gitlab/merge_request_templates/` do projeto-alvo e compartilham o cabeçalho de identificadores.
Se o projeto-alvo alterar esses templates, revisar a cópia correspondente deste pacote.
