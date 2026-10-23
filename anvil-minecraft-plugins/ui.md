# UI interna do jogo

GUI é o caminho principal. Comando abre a GUI; ação direta por comando é atalho para quem já sabe o que quer.

## Escolha da superfície

| Necessidade | Superfície |
| --- | --- |
| Confirmação, formulário, slider, escolha, texto de regras | Dialog API nativa |
| Grade de itens, loja, inventário virtual, paginação | GUI de inventário |
| Estado contínuo (fila, tempo, progresso) | Action bar, bossbar ou scoreboard |
| Momento de destaque (vitória, início de evento) | Title com tempo curto |
| Aviso pontual | Uma linha de chat no formato de chat.md |

Chat não é painel: nada de spam repetitivo para mostrar estado.

## Dialog API

Disponível no Paper desde 1.21.7; cliente precisa ser 1.21.6 ou mais novo.
Dialog pontual: `Dialog.create(...)` com `DialogBase` e `DialogType` e envio por `Audience#showDialog`.
Dialog reutilizável: registro em `RegistryEvents.DIALOG` no bootstrap, o que exige `paper-plugin.yml`.
Entradas: `DialogInput.bool`, `singleOption`, `text` e `numberRange`, cada uma com chave estável.
Botão de ação usa `DialogAction.customClick(Key, payload)`; resposta chega em `PlayerCustomClickEvent`.
Ler valores por `getDialogResponseView()` e jogador por `PlayerGameConnection`; validar tudo no servidor.
Callback local (`DialogAction.customClick(callback, options)`) tem `uses` e `lifetime`; manter uso único.
Fechar com `Audience#closeDialog()`; não usar `closeInventory()` para fechar dialog.
Payload NBT exige `adventure-nbt`, que não vem no Paper; preferir chave e campos de entrada a payload livre.
Dialog na fase de configuração (`AsyncPlayerConnectionConfigureEvent`) segura o login; ter timeout e limpeza.

## Clientes antigos

Network com ViaVersion e ViaBackwards recebe clientes anteriores a 1.21.6, que não renderizam dialog.
Antes de mostrar dialog, checar a versão do cliente pela API do ViaVersion atrás de interface própria.
Cliente antigo recebe a GUI de inventário equivalente ou é bloqueado no servidor que exige dialog; decisão em ADR.
Nunca enviar dialog sem checar: o cliente antigo fica sem tela e sem saída.

## GUI de inventário

Grade, navegação, formato de item, atualização e concorrência com comando seguem [gui.md](gui.md).
Biblioteca mantida para o alvo (InvUI ou Triumph GUI), shaded e relocada, com escolha registrada em ADR.
Toda GUI aplica as regras de integrity.md: cancela click e drag, trata ações especiais e não confia no visual.
Botão é identificado por chave no `PersistentDataContainer` do item, nunca por nome ou material.
GUI que depende de I/O abre com estado de carregamento e atualiza quando o future volta ao scheduler do jogador.
Paginação tem limite por página e não carrega a lista inteira do banco para mostrar uma página.

## Feedback

Formato, cores, anti-spam e supressão durante tela aberta seguem [chat.md](chat.md).
Clique em GUI responde na própria tela e com som; chat não é feedback de clique.
Sucesso, aviso e erro têm sons fixos e consistentes em toda a network.
Texto usa Adventure `Component` e MiniMessage; nenhum `§`, `ChatColor` ou string legada.

## Visual avançado

Modelo de item usa os componentes `item_model`, `equippable` e `tooltip_style`; `CustomModelData` é legado.
Resource pack da network é único e versionado; plugin que precisa de asset contribui para ele, não envia outro pack.
HUD por glifo de fonte, texture de fundo de inventário e modelos de BlockBench dependem desse pack.
Efeito de tela por jogador (`Player#postEffects`, 26.3) só em servidor que já roda a versão.

## Fontes

- [Dialog API](https://docs.papermc.io/paper/dev/dialogs/).
- [Adventure e MiniMessage](https://docs.papermc.io/adventure/minimessage/).
- [InvUI](https://github.com/NichtStudioCode/InvUI).
- [Triumph GUI](https://triumphteam.dev/docs/triumph-gui).
