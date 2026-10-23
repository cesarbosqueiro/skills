# Mensagens no chat

Chat é canal de aviso curto, não painel. Toda mensagem de plugin da network tem o mesmo formato, a mesma paleta e
passa pelo mesmo emissor, para não pesar na tela nem parecer spam.

## Formato

Uma linha: `<Plugin> » <texto>`. O nome do plugin carrega o tom; o resto é neutro.

```text
Kits » Você resgatou o kit Diário.
Kits » O kit Semanal libera em 2d 4h.
Kits » Você não tem permissão para isso.
```

| Parte | Cor | Regra |
| --- | --- | --- |
| Nome do plugin | cor do tom, abaixo | nome curto de exibição, uma palavra quando possível |
| Separador `»` | `#555555` | sempre o mesmo caractere, um espaço de cada lado |
| Texto | `#AAAAAA` (cinza) | frase curta, sem cor própria, termina com ponto |
| Destaque | `#FFFFFF` (branco) | só o dado que importa: nome, valor, tempo, jogador |

| Tom | Cor do nome | Uso |
| --- | --- | --- |
| `INFO` | `#6FB7E9` | estado, instrução, resposta neutra |
| `SUCCESS` | `#7BD88F` | ação concluída |
| `WARN` | `#F2C66D` | recusa esperada: cooldown, limite, requisito faltando |
| `ERROR` | `#F07A7A` | falha: sem permissão, indisponível, erro inesperado |

Cores suaves porque o fundo do chat é escuro e translúcido; vermelho e verde puros cansam e parecem alarme.
No máximo um destaque por frase quando possível, dois no limite; frase inteira em branco anula o destaque.
Sem negrito, sublinhado, gradiente, arco-íris, emoji ou símbolo decorativo no texto comum.
Sem prefixo entre colchetes, nome da network ou tag `[!]`; o nome do plugin já identifica a origem.

## Texto

Uma ideia por mensagem, até cerca de 60 caracteres visíveis; acima disso, reescrever ou dividir a informação.
Voz direta e ativa: "Você resgatou o kit Diário." e não "O kit foi resgatado com sucesso!".
Sem exclamação em sequência, caixa alta ou reticências.
Recusa diz o motivo e, quando existir, o que fazer: "O kit Semanal libera em 2d 4h."
Erro inesperado não expõe causa técnica: "Algo deu errado. Tente novamente em instantes."
Tempo em formato curto e consistente: `45s`, `3m 20s`, `2d 4h`; número com separador do locale.

## Blocos de várias linhas

Só para ajuda, lista curta e resumo pedidos pelo próprio jogador.
Cabeçalho no formato padrão; itens com recuo de dois espaços e marcador `▪` em `#555555`.
Até 8 linhas por bloco; mais que isso vira GUI ou paginação com `/<comando> <página>`.
Sem linha em branco, barra de traços, moldura ou limpeza de chat.

```text
Kits » Comandos
  ▪ /kits — abre o menu de kits
  ▪ /kits resgatar <kit> — resgata direto
```

## Anti-spam

Todo envio passa pelo emissor central (`ChatSender` do core); `player.sendMessage` direto é proibido.

- Mesma chave para o mesmo jogador dentro de 3 s é descartada; o primeiro envio vale.
- Limite por jogador e plugin: 3 mensagens em 5 s; excedente é descartado e contado em telemetria debug.
- Estado contínuo (fila, contagem, progresso) vai para action bar ou bossbar, nunca para chat repetido.
- Feedback de clique em GUI não vai para o chat, conforme gui.md.
- Broadcast para todos os jogadores só para anúncio de evento, com intervalo mínimo configurado na network.
- Mensagem ao entrar no servidor: no máximo uma por plugin, e só quando houver ação pendente do jogador.

## Com GUI ou dialog aberto

Mensagem de plugin para jogador com GUI ou dialog aberto não aparece no chat enquanto a tela estiver aberta.

1. Feedback da própria tela aparece na tela: item do botão, título da linha de status, som e action bar.
2. Mensagem não relacionada à tela entra na fila do jogador no emissor central.
3. No fechamento, a fila é deduplicada por chave e entregue com no máximo 3 mensagens.
4. Excedente vira uma linha de resumo: `Kits » Você tem 4 avisos novos. Use /avisos.` quando houver histórico.
5. Mensagem com validade (convite, contagem) expira na fila e não é entregue atrasada.

O emissor sabe se há tela aberta pela sessão de interação do core, conforme gui.md.
Mensagens de outros plugins e chat entre jogadores ficam fora desse controle; não interceptar pacotes para isso.

## Implementação

Texto vem da chave de tradução e não contém cor: a cor vem do tom e do estilo central do core.
Destaque no arquivo de tradução usa a tag `<hl>`; placeholder entra por `TagResolver`.
`MessageKey` declara o tom de cada chave; administrador muda texto, não muda tom nem formato.
Paleta, separador e nome de exibição ficam em `chat.yml` do core, iguais em todos os servidores.
Som por tom é central: sucesso, aviso e erro têm sons fixos e volume baixo; info não toca som.
