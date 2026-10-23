# Integridade e anti-dupe

Servidores caem, mundos voltam backup e jogadores trocam de servidor no meio de uma ação.
O banco não acompanha o rollback do mundo. Toda entrega é desenhada contra essas três falhas.

## Entrega idempotente

1. Adquirir lock Redis do jogador e recurso.
2. Validar regra de negócio contra o MySQL, nunca contra o inventário.
3. Gravar reserva `PENDING` no livro de entregas.
4. Entregar no mundo pela thread dona do jogador.
5. Confirmar com `UPDATE ... SET status='DELIVERED' WHERE id=? AND status='PENDING'`.
6. Liberar o lock.

Somente uma linha afetada confirma a entrega; zero linhas é entrega já feita ou expirada, e o item não sai de novo.
Crash entre 3 e 5 deixa reserva órfã que expira para `EXPIRED`; reentrega é decisão explícita da feature.
Rollback de mundo não reentrega: o livro diz `DELIVERED`. Compensação de rollback é processo admin auditado.
Jogador que sai entre 3 e 4 recebe na próxima entrada, em qualquer servidor, pela reserva pendente.

## Identidade de item

Item especial carrega UUID próprio no `PersistentDataContainer`, gravado na criação.
Dois itens com o mesmo UUID são cópia: manter um, remover o excedente e registrar `EVENT` de dupe.
Identidade sobrevive a rename e bigorna; nome exibido e lore nunca identificam item.
Pilha acima de `maxStackSize` vinda de fonte não controlada é rejeitada e registrada.

## Janelas de dupe em inventário

- Cancelar `InventoryClickEvent` e `InventoryDragEvent` por padrão em toda GUI; tratar só click deixa drag aberto.
- `COLLECT_TO_CURSOR` (duplo clique) coleta itens iguais do inventário inteiro, incluindo a GUI.
- Shift-click, tecla numérica 1–9 e troca de mão (F) movem item sem clicar no slot da GUI.
- Validar `getClickedInventory()`, `getAction()` e `getClick()`, não apenas `getSlot()`.
- Fechar GUI no quit, no kick, na troca de mundo e na morte; ação pendente é finalizada ou revertida.
- Nunca entregar com base no cursor ou no visual da GUI; o estado vem do caso de uso.

## Validação no servidor

Nada vindo do cliente é confiável: slot, ação, quantidade, argumento de comando, nome de item e payload de dialog.
Limite de negócio (um resgate por dia) é verificado no MySQL de forma atômica, no mesmo passo da reserva.
Debounce por jogador evita spam de clique; debounce é UX, a proteção real é a idempotência.
Permissão é checada no caso de uso, mesmo que o comando ou a GUI já tenham checado.
Erro esperado vira resultado tipado (`AlreadyClaimed`, `OnCooldown`, `Locked`) com chave de tradução.
Erro inesperado registra ERROR com contexto e responde mensagem genérica; `catch (Exception ignored)` é proibido.

## Auditoria

Entrega, remoção por dupe, compensação admin e alteração de saldo geram `EVENT` com jogador, servidor e id.
Comando admin que altera estado de jogador registra autor, valor anterior e valor novo.
Auditoria não depende de Redis; grava no MySQL pelo adapter de telemetria.
