# Network: sincronização e compartilhamento

Todo plugin roda em vários servidores ao mesmo tempo. Projetar como se o jogador estivesse em dois deles.

## Topologia

Proxy (Velocity) na frente; servidores Paper de lobby, survival e eventos atrás, todos no mesmo MySQL e Redis.
Cada servidor tem `server-id` único em `config.yml`; ele aparece em lock, payload, log e coluna de auditoria.
Servidor não descobre os outros por IP; presença de servidor é chave Redis com TTL renovada por heartbeat.
Plugin de Paper não confia em plugin messaging para estado: o canal exige jogador online e não tem entrega garantida.
Transfer packet e cookies (1.20.5+) movem jogador e guardam estado curto no cliente; não substituem MySQL nem Redis.

## Onde cada dado mora

| Tipo de dado | Lugar | Exemplo |
| --- | --- | --- |
| Durável de network | MySQL, fonte de verdade | saldo, kit resgatado, inventário salvo, punição |
| Efêmero de network | Redis com TTL | cooldown, presença, fila de evento, lock |
| Cache de leitura | Memória local com invalidação por pub/sub | ranking, config compartilhada |
| Local do servidor | Memória ou mundo | estado de partida em andamento |

Dado durável nunca vive só no Redis. Chave Redis sem TTL é aceita só como espelho reconstruível do MySQL.
Pergunta de projeto em toda feature: o que o jogador vê igual em todos os servidores? Isso é estado de network.

## Redis

Codec `StringCodec.UTF8` explícito.
Uma `StatefulRedisConnection` compartilhada para comandos, outra dedicada a pub/sub; ambas criadas no bootstrap.
O código depende de interfaces próprias (`NetworkCache`, `NetworkLock`, `NetworkBus`), nunca do Lettuce direto.
Chave: `craftwar:<plugin>:<escopo>:<id>`, por exemplo `craftwar:kits:cooldown:<uuid>`.
Canal: `craftwar:<plugin>:events`; payload JSON pequeno com versão, origem e identificador.

```json
{"v":1,"type":"kit_claimed","origin":"survival-1","id":"0f6c...","player":"<uuid>","kit":"daily"}
```

Consumidor ignora mensagem com `origin` igual ao próprio `server-id` quando já aplicou o efeito localmente.
Consumidor aceita versões conhecidas e descarta versão desconhecida com WARN; não quebra o listener.
Pub/sub não guarda mensagem: servidor desconectado perde o evento e se ressincroniza pelo MySQL ao voltar.
Evento que não pode ser perdido usa Redis Streams com grupo de consumidores e ack, ou fica só no MySQL.
Operação composta no Redis é atômica: `SET NX PX`, `MULTI` ou script Lua carregado uma vez por `SCRIPT LOAD`.
`KEYS` é proibido; varredura usa `SCAN` com limite, fora do tick.

## Cache local coerente

Cache local guarda leitura frequente do MySQL; escrita sempre vai ao MySQL primeiro.
Após commit, publicar invalidação com a chave afetada; cada servidor descarta e relê sob demanda.
Invalidação perdida é coberta por TTL curto no cache local; TTL é o limite de tempo de dado desatualizado aceito.
Nunca publicar o valor novo como verdade; o receptor relê do MySQL ou do espelho Redis versionado.

## Troca de servidor

Troca rápida entre servidores é a origem clássica de dado velho sobrescrevendo dado novo.

1. Servidor de origem finaliza ou aborta transação pendente do jogador.
2. No quit, salva o estado no MySQL com versão incrementada e então libera `craftwar:<plugin>:handoff:<uuid>`.
3. Servidor de destino, no `AsyncPlayerPreLoginEvent`, espera o handoff ser liberado, com timeout.
4. Destino carrega o estado do MySQL e adquire o handoff com seu `server-id` e TTL.
5. Timeout de espera bloqueia a entrada com mensagem de tentar de novo; nunca carrega estado antigo.

Escrita de estado do jogador usa versão otimista: `UPDATE ... WHERE uuid=? AND version=?`.
Zero linhas afetadas é conflito: registrar, recarregar e não sobrescrever.

## Locks distribuídos

Lock é `SET key owner NX PX ttl`, com `owner` = `server-id` mais id aleatório da operação.
Liberação só pelo dono, via script Lua que compara o valor antes de apagar.
TTL cobre o pior caso da operação; operação longa renova o lock antes de expirar ou aborta.
Lock não é a única defesa: a escrita no MySQL continua idempotente, conforme integrity.md.
Recurso disputado entre servidores (resgate, compra, fila) sempre tem lock por jogador e recurso.

## Configuração compartilhada

Config de conexão e identidade é local (`config.yml`, `database.yml`, `redis.yml`) e nunca sai do servidor.
Config de comportamento comum à network (preço, recompensa, horário de evento) mora no MySQL.

- Tabela `craftwar_network_config` com plugin, chave, valor JSON, versão, autor e data.
- Alteração por comando admin ou painel grava nova versão numa transação e publica `config_changed`.
- Cada servidor recarrega, valida e aplica a versão inteira de forma atômica; inválida mantém a anterior com WARN.
- Servidor que sobe lê a versão atual no boot; não depende de ter recebido o evento.
- Override por servidor existe só quando a feature exige, em coluna `server_id` explícita, nunca em YML divergente.

## Degradação

Redis fora do ar: plugin entra em modo degradado com WARN único, recusa operação que exige lock e segue lendo MySQL.
Ação recusada informa o jogador com chave de tradução; não executa sem lock "só desta vez".
Ao reconectar, plugin invalida caches locais, reconstrói espelhos e registra o tempo fora do ar.
MySQL fora do ar: ações que escrevem estado durável são recusadas; nenhuma fila local promete gravar depois.

## Fontes

- [Lettuce](https://redis.github.io/lettuce/).
- [Distributed locks com Redis](https://redis.io/docs/latest/develop/clients/patterns/distributed-locks/).
- [Redis Streams](https://redis.io/docs/latest/develop/data-types/streams/).
- [Velocity](https://docs.papermc.io/velocity/).
