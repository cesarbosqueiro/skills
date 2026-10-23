# GUIs de inventário

Toda GUI da network segue a mesma grade, os mesmos ícones de navegação e o mesmo formato de item.
Quem aprendeu uma GUI usa todas sem ler.

## Grade

Tamanho por tipo de tela, fixo: menu de 3 linhas, lista paginada e loja de 6 linhas, confirmação de 3 linhas.
Borda de vidro cinza (`GRAY_STAINED_GLASS_PANE`) sem tooltip, via componente `TOOLTIP_DISPLAY` oculto.
Conteúdo ocupa a área interna: colunas 2 a 8 das linhas internas. Lista de 6 linhas mostra 28 itens por página.
Última linha é a barra de navegação, com posições fixas em toda GUI de 6 linhas:

| Slot | Botão | Ícone |
| --- | --- | --- |
| 45 | Voltar à tela anterior (só se houver anterior) | `ARROW` |
| 48 | Página anterior (só se houver) | `SPECTRAL_ARROW` |
| 49 | Informações da tela ou fechar | `BOOK` ou `BARRIER` |
| 50 | Próxima página (só se houver) | `SPECTRAL_ARROW` |
| 53 | Ação contextual: filtro ou ordenação | `HOPPER` ou `COMPARATOR` |

Menu de 3 linhas: conteúdo centralizado na linha do meio (slots 10 a 16), fechar no slot 22.
Confirmação: confirmar no slot 11 (`LIME_CONCRETE`), resumo no 13, cancelar no 15 (`RED_CONCRETE`).
Botão ausente não é substituído por vidro diferente: a posição fica com a borda.
Profundidade máxima de três telas; voltar sempre retorna à anterior com página e filtro preservados.

## Título

Formato `<Plugin> » <Tela>` em `#404040`, com o nome do plugin em `#1F6FA8`; até 32 caracteres visíveis.
Página só aparece no título quando houver mais de uma: `Kits » Diários (2/5)`.
Fundo do inventário é claro: cores do chat não servem no título; usar tons escuros.

## Item

Ícone do mesmo tipo de coisa é o mesmo material em toda a network; mapa de ícones mora no core.
Nome sem itálico (`<!italic>`), na cor do estado; lore em blocos separados por uma linha vazia:

```text
Kit Diário                         nome: #7BD88F disponível, #F2C66D em espera, #F07A7A bloqueado
Itens básicos para começar o dia.  descrição: #AAAAAA, até 3 linhas de até 30 caracteres

Status: Disponível                 rótulo #AAAAAA, valor na cor do estado
Recarga: 24h

▸ Clique esquerdo para resgatar    ação: marcador #555555, texto #AAAAAA, tecla em #FFFFFF
▸ Clique direito para ver itens
```

Até 10 linhas de lore. Sem lore decorativa, citação ou separador de traços.
Estado bloqueado mostra o motivo e como liberar; item bloqueado não some da lista.
Clique esquerdo é a ação principal, direito é detalhe, shift é ação em massa; clique do meio não tem função.
Toda ação disponível aparece na lore; ação sem dica não existe.
Item de navegação e borda são construídos uma vez e reutilizados.

## Atualização da tela

Clique atualiza só os slots afetados; reabrir o inventário para atualizar é proibido (pisca e perde o cursor).
Ação em andamento troca o botão para estado de carregamento e bloqueia novo clique nele até a resposta.
Resultado aparece no próprio botão por até 2 s (nome e lore de sucesso ou recusa) com som do tom.
Contagem regressiva atualiza no máximo a cada 1 s, só enquanto a tela estiver aberta.
Mudança de estado vinda de fora (outro servidor, comando admin) re-renderiza a tela aberta do jogador.

## Sessão de interação

O core mantém uma sessão por jogador: `IDLE`, `VIEWING(tela, versão do estado)` ou `PENDING(operação)`.
A sessão é a fonte para o emissor de chat, para o comando e para a GUI; nenhuma tela guarda estado próprio solto.

| Situação | Comportamento |
| --- | --- |
| Comando que abre tela com outra tela aberta | fecha a atual e abre a nova no próximo tick |
| Comando que altera estado com tela do mesmo recurso aberta | executa e re-renderiza a tela com o estado novo |
| Comando ou clique com operação `PENDING` no mesmo recurso | recusa com aviso de espera; não enfileira |
| Clique em tela com versão de estado antiga | caso de uso recusa, tela re-renderiza; nada é entregue |
| Admin altera estado de jogador com tela aberta | tela do jogador re-renderiza ou fecha com aviso |
| Jogador troca de servidor, morre, muda de mundo ou sai | tela fecha e operação pendente é finalizada ou revertida |

GUI e comando chamam o mesmo caso de uso; a guarda de operação pendente mora no caso de uso, não na tela.
Guarda local por jogador e recurso evita clique duplo; lock Redis cobre o mesmo recurso em outro servidor.
Clique carrega a versão do estado que a tela mostrava; o caso de uso compara com a versão atual antes de agir.
Abrir ou fechar inventário dentro de `InventoryClickEvent` é agendado para o próximo tick no scheduler do jogador.
`InventoryCloseEvent` com motivo de troca de tela não encerra a sessão; só fechamento real volta para `IDLE`.

## Fontes

- [Data Components](https://docs.papermc.io/paper/dev/data-component-api/).
- [InventoryCloseEvent.Reason](https://jd.papermc.io/paper/org/bukkit/event/inventory/InventoryCloseEvent.Reason.html).
