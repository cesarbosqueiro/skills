## Contrato de documentação

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos dos templates.

## Conteúdo

- Documento de entrega: sem avisos, TODOs, pendências, ressalvas ou "a validar".
- Toda afirmação tem origem no cartão, no MR do GitLab ou no diff; não inventar comportamento ou tela.
- Falar do que mudou, onde e qual o impacto; não narrar o processo de desenvolvimento.
- Citar arquivos, classes e métodos principais com crase; não colar diff nem blocos de código extensos.
- Impacto cita telas, rotinas, permissões, integrações, dados ou banco/Maker realmente afetados.
- Casos de teste usam passos reais da tela ou fluxo afetado, com mensagens e valores do código.
- Regressão cobre fluxos vizinhos tocados pelo diff, não exemplos genéricos de salvar e excluir.
- Seção sem conteúdo real é omitida, como evidências sem anexo; o cabeçalho de identificadores nunca é omitido.
- Cabeçalho de identificadores segue exatamente o formato de [inputs.md](inputs.md#identificadores).
- Os três identificadores são sempre links clicáveis; faltando repositório do Maker ou MR, perguntar.

## Forma

- Português do Brasil, frases curtas e diretas; uma ideia por item de lista.
- Descrição, causa raiz e motivação em até três frases cada.
- Preservar títulos e emojis dos templates; não criar seções fora do template do tipo.
- Checkbox de requisito entregue usa `[x]`; checkbox de QA permanece `[ ]` para o testador.

## Dados sensíveis

- Não copiar dados de clientes, tokens, senhas, e-mails ou documentos pessoais do cartão ou do MR.
- A saída dos scripts já é sanitizada; manter a sanitização ao resumir e não reverter máscaras.
- Anexos são referenciados pelo nome e link do Jira, sem baixar ou reproduzir conteúdo sensível.

## Entrega

- Caminho: `reviews/to-code-review-<CARTAO>.md`; arquivo existente é sobrescrito somente após confirmação.
- Resposta final: caminho do arquivo, tipo usado e resumo de uma linha.
- Não commitar, não publicar no MR e não comentar no Jira sem pedido explícito.
