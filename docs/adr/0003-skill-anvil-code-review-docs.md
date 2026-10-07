# ADR 0003: unificar a documentação de entrega de cartão em anvil-code-review-docs

- Estado: aceito por delegação para criação da skill.
- Data: 2026-10-07.
- Responsável pela implementação documental: agente nesta sessão.
- Evidência: pedido do usuário para unificar as skills de documentação de bugfix e feature em uma só, no padrão
  dos templates de MR do projeto-alvo, com entradas por pergunta e bloqueio por pendência de escopo.
- Escopo da decisão: organização e conteúdo deste pacote; não altera os templates nem os scripts do projeto-alvo.

## Contexto

Existiam duas skills quase idênticas, uma para bugfix e outra para feature, que diferiam só no template final.
O projeto-alvo mantém quatro templates de MR (bugfix, feature, hotfix, refactor) com o mesmo cabeçalho de
identificadores. O cartão Jira sempre pode ser derivado do nome da branch (`IPTEC-6109-DEV`), e o link do cartão
segue formato fixo. O documento gerado é de entrega: não pode conter avisos ou escopo incompleto.

## Alternativas

Manter uma skill por tipo duplica coleta, regras e validação em quatro pacotes que divergiriam com o tempo.
Colocar a skill dentro do projeto-alvo, junto dos scripts, acoplaria o catálogo a um repositório específico e
impediria reutilizá-la em outros projetos com a mesma estrutura `.windsurf/skills/`.
Ler os templates diretamente de `.gitlab/merge_request_templates/` evitaria cópia, mas os originais contêm
placeholders genéricos e não têm a seção de impacto pedida pelo usuário.

## Decisão

Criar `anvil-code-review-docs`: um pacote independente com `SKILL.md`, contrato de documentação (`quality.md`),
entradas e coleta (`inputs.md`), validação de escopo (`scope-check.md`) e um template por tipo em `assets/`.
O cartão vem da branch; tipo, ID do repositório do Maker e MR do GitLab são perguntados quando ausentes.
O cabeçalho de identificadores tem formato fixo e clicável: branch completa entre `#` com link do cartão,
URL fixa do Maker variando só o ID do repositório e link do MR no projeto GitLab derivado do remote.
A skill roda na raiz do projeto-alvo e usa caminhos relativos para `.windsurf/skills/get-jira-issue` e
`.windsurf/skills/get-gitlab-mr`. Pendência de escopo bloqueia a geração até o usuário decidir; se ele seguir,
o documento continua sem avisos e as pendências ficam apenas na resposta.

## Consequências

Os templates são cópias adaptadas dos templates de MR do projeto-alvo; mudanças lá exigem revisar `assets/`.
A skill depende de o projeto-alvo fornecer os scripts e `auth.json`; sem eles, só orienta a configuração.
O padrão de branch e o domínio Jira são fixos para a IXCSoft; outro padrão exige revisar `inputs.md`.

## Verificação e revisão

Links internos Markdown do pacote verificados contra os arquivos existentes; linhas em até 120 colunas.
Templates conferidos contra `bugfix.md`, `feature.md`, `hotfix.md` e `refactor.md` do projeto-alvo.
Não houve execução contra cartão e MR reais nesta tarefa.
Rever se o projeto-alvo mudar os templates de MR, o padrão de branch ou a localização dos scripts.

## Evidências consultadas

- Skills originais `documentation-for-code-review-bug` e `documentation-for-code-review-feat`, fornecidas pelo
  usuário nesta sessão.
- `.gitlab/merge_request_templates/` e `.windsurf/skills/` do projeto `base-estrutura-5`, lidos nesta sessão.
- Skills `code-review`, `pre-card` e `analise-tecnica` do mesmo projeto, como referência de mapeamento de branch.
