# Entradas e coleta

## Cartão

Sempre derivado da branch atual, sem perguntar ao usuário.

```bash
git branch --show-current
```

`<BRANCH>` é o nome completo da branch: `IPTEC-12789-MASTER`.
`<CARTAO>` é o prefixo `[A-Z]+-[0-9]+` da branch: `IPTEC-12789`.
Branch fora do padrão: perguntar o cartão; número isolado recebe o prefixo `IPTEC-`.

## Perguntas

Perguntar somente o que não vier em `$ARGUMENTS`, todas na mesma interação:

1. Tipo: `bugfix`, `feature`, `hotfix` ou `refactor`.
2. Repositório do Maker: ID do repositório, como `QPIRDCIMF`.
3. Merge Request: número do MR no GitLab do projeto, como `24626`, ou a URL completa.

Rótulos aceitos em `$ARGUMENTS`: `tipo`; `repo`, `repositório` ou `maker`; `mr`, `merge` ou `merge request`.

## Projeto no GitLab

`<PROJETO_GITLAB>` vem do remote do projeto atual, sem host e sem `.git`.

```bash
git remote get-url origin
```

`git@gitlab.ixcsoft.com.br:geral/base-estrutura-5.git` resulta em `geral/base-estrutura-5`.
MR informado por URL: usar o caminho e o número da própria URL.

## Identificadores

Formato obrigatório e invariável do cabeçalho; todos os itens são links clicáveis:

```markdown
* **Cartão do JIRA:** [#<BRANCH>#](https://ixcsoft.atlassian.net/browse/<CARTAO>)
* **Repositório do Maker:** [<REPO_MAKER>](https://maker.ixcsoft.com.br/app/adm?projeto=5&repositorio=<REPO_MAKER>)
* **Merge Request:** [!<MR>](https://gitlab.ixcsoft.com.br/<PROJETO_GITLAB>/-/merge_requests/<MR>)
```

Exemplo preenchido:

```markdown
* **Cartão do JIRA:** [#IPTEC-12789-MASTER#](https://ixcsoft.atlassian.net/browse/IPTEC-12789)
* **Repositório do Maker:** [QPIRDCIMF](https://maker.ixcsoft.com.br/app/adm?projeto=5&repositorio=QPIRDCIMF)
* **Merge Request:** [!24626](https://gitlab.ixcsoft.com.br/geral/base-estrutura-5/-/merge_requests/24626)
```

- Texto do cartão é a branch completa entre `#`; o link usa só `<CARTAO>`, sem sufixo de ambiente.
- URL do Maker é fixa; muda apenas o ID do repositório, repetido no texto e no parâmetro `repositorio`.
- Texto do MR é `!` seguido do número; o link aponta para o MR no projeto do GitLab.
- Não acrescentar títulos, descrições ou texto após os links.

## Coleta

```bash
python3 .windsurf/skills/get-jira-issue/script.py <CARTAO>
python3 .windsurf/skills/get-gitlab-mr/script.py "<PROJETO_GITLAB> <MR>"
```

Erro de credencial: orientar a configuração de `auth.json` conforme `.windsurf/skills/get-jira-issue/SKILL.md`.
Não exibir nem copiar o conteúdo de `auth.json`.

## Diff da branch

Branch base vem do campo **hotfix** do cartão: MASTER→master, BETA→beta, RC→RC, STAGING→staging, DEV→dev.
Campo ausente: usar o sufixo da branch atual (`-DEV` → dev); sem sufixo, perguntar a base.

```bash
git fetch origin <base>
git log --oneline origin/<base>..HEAD
git diff origin/<base>...HEAD --stat
git diff origin/<base>...HEAD
```

Alterações não commitadas também entram na análise com `git status --short` e `git diff`.
Ler contexto fora do diff quando necessário para explicar causa raiz ou impacto.
