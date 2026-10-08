# Entradas e coleta

## Cartão do retrabalho

Vem de `$ARGUMENTS` (ID ou URL do Jira). Ausente: derivar da branch atual.

```bash
git branch --show-current
```

`<CARTAO>` é o prefixo `[A-Z]+-[0-9]+` da branch: `IPTEC-12782-RC` resulta em `IPTEC-12782`.
Número isolado recebe o prefixo `IPTEC-`. Sem cartão derivável: perguntar.

## Branch de referência

Vem do campo **hotfix** do cartão: MASTER→master, BETA→beta, RC→RC, STAGING→staging, DEV→dev.

```bash
git fetch origin <base>
```

Ler o código em `origin/<base>`, não na branch atual, salvo pedido do usuário.

## Convenção de branches e cartões

- Nome da branch é `<CARTAO>-<ALVO>`: `IR-6212-BETA`, `IPTEC-2770-RC`, `IPFC-2770-QICDNBSIG-MASTER`.
- O Jira é sempre `https://ixcsoft.atlassian.net`; qualquer prefixo (`IR`, `IPTEC`, `IPFC`, `IPERP`) é buscável.
- Cartão movido de projeto mantém o ID antigo como redirecionamento: buscar `IR-6212` pode retornar `IPTEC-4199`.
  Registrar os dois IDs.
- Branches de integração (`IPTEC-RC`, `IR-DEV`, `*-MR-*-INTO-*`, `mr-rc-into-master`) não identificam cartão.

## Coleta

```bash
python3 .windsurf/skills/get-jira-issue/script.py <CARTAO>
python3 .windsurf/skills/get-gitlab-mr/script.py "<PROJETO_GITLAB> <MR>"
```

`<PROJETO_GITLAB>` vem de `git remote get-url origin`, sem host e sem `.git`.
O número do MR do cartão de origem costuma estar no campo "Descrição do Desenvolvimento" ou nos comentários.
Erro de credencial: orientar `auth.json` conforme `.windsurf/skills/get-jira-issue/SKILL.md`.

Saída longa de MR: salvar em arquivo temporário fora do repositório e buscar por termos do sintoma.

## Cartões relacionados

Ler também:

- Cartões citados no relato, na análise inicial ou em "Histórico / Referência" do cartão do retrabalho.
- Links do Jira: "Original", "is duplicated by", "relates to", "causes".
- Cartões de cada branch que tocou os arquivos do sintoma, conforme [method.md](method.md#histórico-dos-arquivos).
