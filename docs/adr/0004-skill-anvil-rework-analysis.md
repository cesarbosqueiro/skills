# ADR 0004: investigar retrabalho com anvil-rework-analysis

- Estado: aceito por delegação para criação da skill.
- Data: 2026-10-08.
- Responsável pela implementação documental: agente nesta sessão.
- Evidência: pedido do usuário, após a investigação do cartão IPTEC-12782, para criar uma skill que descubra
  retrabalhos, entenda o contexto e explique por que as alterações de origem foram feitas daquela forma.
- Escopo da decisão: organização e conteúdo deste pacote; não altera os scripts do projeto-alvo.

## Contexto

No IPTEC-12782 a importação de CGNAT A10 enviava um bloco CIDR num comando que aceita apenas um IP. O rastreio
mostrou que o defeito entrou no IPTEC-4199 (branch `IR-6212-BETA`) por reaproveitamento de variável, e que o
mesmo commit desfez em silêncio o suporte a pool de IP único entregue pelo IPTEC-4568. O blame apontava para um
refactor posterior, o cartão de origem tinha sido movido de projeto e nenhum teste cobria os dois cenários.
O caminho até essas conclusões foi manual e dependeu de passos que se repetem em qualquer retrabalho.

## Alternativas

Estender `anvil-code-review-docs` misturaria documento de entrega, que não admite pendências, com investigação,
que precisa registrar hipóteses e conflitos em aberto.
Estender `analise-tecnica` do projeto-alvo acoplaria o método a um repositório e ao limite de 60 linhas daquele
entregável, insuficiente para linha do tempo e matriz de regressão.
Automatizar o rastreio em script exigiria heurística de intenção que só a leitura de cartão, MR e review fornece.

## Decisão

Criar `anvil-rework-analysis`, pacote independente no formato de `anvil-code-review-docs`: `SKILL.md`, contrato
(`quality.md`), coleta (`inputs.md`), método de rastreio (`method.md`), verificação entre cartões
(`regression-check.md`) e template de relatório em `assets/`. O método registra as armadilhas observadas no
IPTEC-12782 como checklist. A saída inclui os campos de "Descrição da Análise do Retrabalho" do Jira.
A skill não altera código; correções ficam sugeridas no relatório.

## Consequências

A convenção de branch `<CARTAO>-<ALVO>`, o domínio Jira e o mapeamento hotfix→branch são fixos para a IXCSoft.
A skill depende dos scripts `get-jira-issue` e `get-gitlab-mr` e de `auth.json` no projeto-alvo.
A lista de armadilhas deve crescer a cada retrabalho investigado.

## Verificação e revisão

Links internos verificados contra os arquivos existentes; linhas em até 120 colunas.
O método foi derivado da investigação real do IPTEC-12782 nesta sessão; a skill ainda não foi executada
de forma isolada contra outro cartão.

## Evidências consultadas

- Cartões IPTEC-12782, IPTEC-4199 (IR-6212), IPTEC-2770, IPTEC-4568 e IPTEC-3334, lidos nesta sessão.
- MR !19409 e histórico de `FunctionA10ThunderService.php` e `A10Thunder.php` em `origin/RC` de
  `base-estrutura-5`.
- Pacote `anvil-code-review-docs` e ADR 0003 deste repositório, como referência de estrutura.
