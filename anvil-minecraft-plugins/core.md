# Core da network

O core concentra toda a infraestrutura: banco, Redis, tradução, configuração e telemetria.
O plugin de feature escreve domínio, casos de uso, comandos, listeners e telas; o resto vem do core.

## Contrato

O core é distribuído como plugin `CraftWarCore` com módulo de API separado (`craftwar-core-api`).
Plugin de feature depende de `craftwar-core-api` como `compileOnly` e declara `depend: [CraftWarCore]`.
O plugin de feature obtém os serviços do core no `onEnable` pelo `ServicesManager` e os injeta por construtor.
A API do core expõe interfaces e `record`; implementação, Lettuce, HikariCP e driver JDBC ficam internos ao core.
Com o core como plugin, cada servidor tem uma conexão Redis e um pool SQL compartilhados, com cota por plugin.
API do core segue versionamento semântico; quebra de contrato exige versão major e deploy coordenado.
Alternativa de biblioteca shaded só com ADR: ela multiplica pools e conexões por plugin.

## Serviços esperados

| Serviço | Responsabilidade |
| --- | --- |
| `Database` | pool por cota de plugin, `TransactionRunner`, migração versionada com lock |
| `NetworkCache` | cache com TTL e invalidação por evento |
| `NetworkLock` | lock com dono, TTL, renovação e liberação condicional |
| `NetworkBus` | pub/sub e streams com payload versionado e origem |
| `PlayerHandoff` | salvar no quit, esperar e adquirir no login entre servidores |
| `DeliveryLedger` | reserva, confirmação idempotente e expiração de entregas |
| `Translator` | carga e validação de `lang/`, locale do jogador, fallback e alertas |
| `ConfigLoader` | YML em UTF-8 tipado e validado, reload atômico, config de network versionada |
| `ChatSender` | formato e tom das mensagens, anti-spam e fila durante tela aberta |
| `InteractionSession` | sessão por jogador: tela aberta, versão do estado e operação pendente |
| `GuiKit` | grade, barra de navegação, ícones, borda e histórico de telas |
| `Telemetry` | console padronizado e lote assíncrono em `craftwar_plugin_logs` |
| `PluginExecutors` | executor de I/O com virtual threads e retorno ao scheduler dono |

Os contratos de cada serviço seguem network.md, persistence.md, integrity.md, threading.md e configuration.md.

## Enquanto o core não existe

Infraestrutura fica no pacote `com.craftwar.<plugin>.infrastructure`, com os mesmos nomes de interface da tabela.
Domínio e aplicação dependem só das interfaces; extrair para o core vira troca de wiring no bootstrap.
Cada classe de infraestrutura é listada na triagem como candidata ao core.
Segundo plugin que precisar da mesma infraestrutura dispara a criação do core; copiar entre plugins é proibido.

## Evolução do core

Capacidade nova que serve a mais de um plugin entra no core, não no plugin.
Pedido ao core descreve contrato, consumidores e falhas; a mudança tem teste de contrato no próprio core.
Plugin de feature nunca acessa tabela, chave Redis ou canal de outro plugin; integração passa por API ou evento.
Tabelas e chaves da infraestrutura usam prefixo `craftwar_core_` e `craftwar:core:`.
