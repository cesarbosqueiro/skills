## Contrato de investigação

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos do template.

## Autorização

- Analisar só alvos que o usuário possui ou está autorizado a analisar; em dúvida, perguntar antes.
- Não contornar DRM, licenciamento, ativação ou proteção anticópia, nem extrair segredos de terceiros.
- Runtime e captura de processo executam o alvo com as permissões do usuário: pedir confirmação antes.
- Nunca escolher um app de exemplo em nome do usuário. Nome legível vira um artefato instalado só sem ambiguidade.

## Evidência

- Toda conclusão cita Evidence ID, endereço, caminho de módulo ou `arquivo:offset` verificável.
- Separar observado, inferido e desconhecido; hipótese traz o dado que a confirmaria ou descartaria.
- Preservar limitações e cobertura incompleta que o REA retorna; não arredondar "parcial" para "completo".
- Investigação ampla só é concluída quando todas as perguntas do checklist têm estado com evidência.

## Forma

O leitor tem pouco tempo e memória de trabalho curta. Relatório e resposta seguem estas regras:

- Primeira linha: o mecanismo encontrado, em uma frase. Segunda: a próxima ação concreta.
- Português do Brasil, frases curtas; uma ideia por item; nenhuma frase de abertura ou de fechamento.
- Seções de até cinco itens. Mais itens: agrupar e citar só os que respondem à pergunta.
- Pseudocódigo ou assembly de até dez linhas, só a parte decisiva; o resto vira referência ao Evidence ID.
- Status visível: ✅ respondida, 🟡 parcial, ⬜ em aberto. Passos em lista numerada, um por item.
- Erro descrito por causa e efeito, sem adjetivo. Seção sem conteúdo real é omitida.
- Resposta no chat: mecanismo, perguntas em aberto, caminho do relatório e uma próxima ação; até dez linhas.

## Dados sensíveis

- Não copiar para o relatório chaves, tokens, senhas, certificados ou dados pessoais achados no artefato;
  registrar só que existem, onde, e o Evidence ID.
- URLs internas, IPs e domínios do alvo saem mascarados; exemplos usam `192.0.2.0/24` ou `example.com`.
- O REA roda local; o resultado das ferramentas vai ao provedor do modelo. Avisar antes de analisar artefato
  confidencial.

## Entrega

- Caminho: `reviews/re-<ALVO>.md`; arquivo existente é sobrescrito somente após confirmação.
- Extrações, bundles exportados e saídas temporárias ficam fora do repositório do projeto.
- Configuração de agente só muda por [setup.md](setup.md), com plano revisado e aprovação.
