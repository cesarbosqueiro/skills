## Contrato de investigação

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos do template.

## Evidência

- Toda afirmação cita origem verificável: commit, `arquivo:linha`, cartão, MR ou comentário do review.
- Separar fato de hipótese. Hipótese vem marcada como tal, com o dado que a confirmaria ou descartaria.
- Comprovar com execução quando possível: script ou teste mínimo que reproduza o comportamento antes e depois.
- "Não há justificativa" exige ter lido cartão, descrição do MR e discussão do review, e citar que foram lidos.
- Commit de refactor, formatação ou lint não é origem; continuar o rastreio até a mudança de comportamento.
- Mensagem de commit não prova intenção; a intenção vem do cartão, do MR ou da discussão.

## Neutralidade

- Descrever decisões e mecanismos, não pessoas. Autor aparece só como metadado do commit, sem juízo.
- Falha de teste, de review ou de requisito é registrada como lacuna de processo, com a evidência.

## Forma

O leitor tem pouco tempo e memória de trabalho curta. Relatório e resposta seguem estas regras:

- Primeira linha: conclusão (é ou não é retrabalho, de qual cartão). Segunda: a próxima ação concreta.
- Português do Brasil, frases curtas; uma ideia por item; nenhuma frase de abertura ou de fechamento.
- Seções de até cinco itens. Mais itens: agrupar (ex.: "Outros 5 cartões do fluxo") e citar só os quebrados.
- Matriz só com linhas quebradas ou em risco; o que está ok vira uma linha agregada.
- Linha do tempo completa fica fora do relatório; citar só o número de cartões no fluxo e o período.
- Diff de até cinco linhas, só quando a linha decisiva não se explica em texto.
- Status visível: ❌ quebrado, ✅ ok, ⬜ falta fazer. Correção em lista numerada, um passo por item.
- Erro descrito por causa e efeito, sem adjetivo. Seção sem conteúdo real é omitida.
- Resposta no chat: conclusão, regressões, caminho do arquivo e uma próxima ação; no máximo dez linhas.

## Dados sensíveis

- Não copiar dados de clientes, IPs, domínios, tokens, senhas, e-mails ou documentos do cartão ou do MR.
- A saída dos scripts já é sanitizada; manter a sanitização e não reverter máscaras.
- Exemplos de configuração usam faixas de documentação (`192.0.2.0/24`, `198.51.100.0/24`, `203.0.113.0/24`)
  ou faixas privadas, nunca os valores do cliente.
- Não exibir nem copiar o conteúdo de `auth.json`.

## Entrega

- Caminho: `reviews/rework-<CARTAO>.md`; arquivo existente é sobrescrito somente após confirmação.
- Scripts e saídas temporárias ficam fora do repositório do projeto-alvo.
- Não trocar de branch com alterações locais pendentes; ler outras branches com `git show <ref>:<arquivo>`.
