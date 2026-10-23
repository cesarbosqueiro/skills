# Threads, schedulers e I/O

## Regra do tick

A thread de tick tem 50 ms para o servidor inteiro, dividido entre todos os plugins da instância.
Nenhum I/O na thread de tick: banco, Redis, HTTP, disco, DNS e `join()` de future. Sem exceção por ser rápido.
Nenhuma leitura ou escrita de mundo, entidade, bloco ou inventário fora da thread dona.
Fluxo padrão: evento no tick, I/O no executor do plugin, retorno ao scheduler dono, aplicação no mundo.

```java
deliveryService.claim(playerId, kitKey)
    .thenAccept(claimOutcome -> player.getScheduler().run(plugin, task -> applyOutcome(player, claimOutcome), null));
```

Fragmento: `player.getScheduler().run` retorna `null` quando o jogador já saiu; tratar a recusa como cancelamento.
Callback que volta ao mundo revalida o alvo: jogador online, entidade válida, chunk carregado.

## Schedulers

`BukkitScheduler` não está deprecado no Paper e funciona; esta skill usa os schedulers por região por portabilidade.
Os quatro schedulers abaixo existem na API do Paper, rodam na thread principal no Paper e na região certa no Folia.

- `GlobalRegionScheduler`: tarefa sem local nem entidade, como anúncio e rotação de evento.
- `RegionScheduler`: tarefa num local; recebe `Location` ou mundo e chunk.
- `Entity#getScheduler()`: tarefa num jogador ou entidade; acompanha a entidade e cancela quando ela some.
- `AsyncScheduler`: tarefa fora do tick com atraso ou repetição em tempo real.

Jogador e entidade nunca usam `RegionScheduler`; a entidade pode mudar de região antes da execução.
Task repetitiva começa pelo maior intervalo que atende o requisito; período de 1 tick exige justificativa medida.
Toda task guardada tem dono e é cancelada no fim da feature e no `onDisable`.
`folia-supported: true` só depois de testar em Folia cada acesso; declarar sem testar é falso.

## Executores do plugin

I/O roda em executor próprio criado no bootstrap e fechado no `onDisable`.
Executor de JDBC usa virtual threads; o limite real de concorrência é o pool do HikariCP.
Lettuce já é assíncrono; usar a API async ou reativa e não bloquear thread do Netty do Lettuce.
Handler de pub/sub roda em thread do Lettuce: desserializar ali e despachar ao scheduler antes de tocar o mundo.
Trabalho de CPU pesado (geração de schematic, cálculo de ranking) vai para executor limitado, não para o tick.
`AsyncScheduler` serve para agenda; não é executor de I/O sem limite.

## Timeouts e falha

Toda chamada a MySQL e Redis tem timeout; timeout vira falha tipada, não espera infinita.
Future que falha é tratado com `exceptionally` ou `handle` e registrado com contexto do jogador e da ação.
Jogador recebe mensagem traduzida quando a ação falha; sem stacktrace no chat.
Falha de Redis no meio da operação segue as regras de degradação de network.md.

## Shutdown

`onDisable` é o único lugar onde bloquear é aceitável, sempre com prazo.

1. Parar de aceitar ação nova: desregistrar listeners e marcar o plugin como encerrando.
2. Cancelar tasks agendadas do plugin.
3. Salvar estado pendente de jogadores online em lote, com timeout total.
4. Esvaziar a fila de telemetria com timeout.
5. Liberar locks Redis possuídos por este servidor e fechar conexões Redis.
6. Fechar executores com `shutdown` e `awaitTermination`; fechar o pool SQL por último.

Timeout estourado é registrado com o que ficou pendente; o servidor não fica preso no desligamento.

## Fontes

- [Scheduler do Paper](https://docs.papermc.io/paper/dev/scheduler/).
- [Folia e schedulers](https://docs.papermc.io/folia/reference/overview/).
- [Lettuce async](https://redis.github.io/lettuce/user-guide/async-api/).
