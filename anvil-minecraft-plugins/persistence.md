# Persistência e telemetria

## MySQL

MySQL ou MariaDB é obrigatório e é a fonte de verdade da network; não existe modo de produção sem banco.
SQLite não é suportado em produção: não tem visão compartilhada entre servidores. Testes usam o dialeto real.
Pool HikariCP único por plugin, criado no bootstrap e fechado por último no `onDisable`.
`maximumPoolSize` pequeno (até 10 por plugin), `connectionTimeout` explícito e `leakDetectionThreshold` em dev.
A soma dos pools de todos os plugins de todos os servidores cabe no `max_connections` do banco; registrar a conta.
Banco, tabela e conexão em `utf8mb4`, conforme encoding.md.
Driver e credenciais vêm de `database.yml`; senha nunca aparece em log nem em mensagem de erro.

## Repositories

Interface em `repository/` descreve operações de negócio: `findProfile`, `reserveDelivery`, `confirmDelivery`.
Implementação SQL usa `PreparedStatement` sempre; concatenar valor em SQL é falha de segurança.
Repository não abre transação por conta própria quando o caso de uso coordena várias escritas.
Consulta de listagem tem `LIMIT`, ordem determinística e índice para o filtro usado.
Mapeamento de linha para `record` fica num único método por tabela.

## Transações

Operação que toca mais de uma tabela roda numa transação com fronteira no caso de uso.
Transação não envolve Redis, HTTP nem espera de jogador; lock Redis é adquirido antes e liberado depois.
Escrita de estado do jogador usa coluna `version` para concorrência otimista, conforme network.md.
Deadlock e falha de serialização são transitórios: repetir com limite e backoff; o resto é falha definitiva.

## Migrações

Schema é criado e alterado por migrações versionadas, ordenadas e imutáveis depois de publicadas.
Tabela `craftwar_schema_version` por plugin registra versão aplicada, data e servidor que aplicou.
Migração roda no boot com lock (`GET_LOCK` do MySQL ou lock Redis); dois servidores subindo juntos não migram juntos.
Servidor com código mais antigo que o schema recusa iniciar o plugin com erro claro.
Mudança destrutiva é feita em duas versões: adicionar e migrar dados, depois remover após todos os servidores subirem.
Nome de tabela: `craftwar_<plugin>_<entidade>`; tabelas compartilhadas da network ficam no `craftwar-core`.

## Livro de entregas

Toda entrega de item, moeda ou permissão passa por um livro com estado, conforme integrity.md.

```sql
CREATE TABLE IF NOT EXISTS craftwar_kits_delivery (
  id           BINARY(16)   NOT NULL PRIMARY KEY,
  player_uuid  BINARY(16)   NOT NULL,
  reward_key   VARCHAR(64)  NOT NULL,
  status       ENUM('PENDING','DELIVERED','EXPIRED') NOT NULL,
  server_id    VARCHAR(32)  NOT NULL,
  created_at   TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  delivered_at TIMESTAMP(3) NULL,
  INDEX idx_player_status (player_uuid, status)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
```

Fragmento de referência: colunas mudam por feature; `id` e `status` não.

## Telemetria

Todo plugin registra em console e na tabela compartilhada da network, pelo adapter `telemetry/`.
O resto do código nunca chama o logger do Bukkit direto.

```sql
CREATE TABLE IF NOT EXISTS craftwar_plugin_logs (
  id          BIGINT AUTO_INCREMENT PRIMARY KEY,
  server_id   VARCHAR(32)  NOT NULL,
  plugin      VARCHAR(48)  NOT NULL,
  level       ENUM('INIT','READY','WARN','ERROR','STOP','EVENT') NOT NULL,
  event_type  VARCHAR(64)  NOT NULL,
  message     VARCHAR(512) NOT NULL,
  context     JSON         NULL,
  created_at  TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  INDEX idx_plugin_level_time (plugin, level, created_at),
  INDEX idx_server_time (server_id, created_at)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
```

Console usa `getSLF4JLogger()` com níveis INIT, READY, WARN, ERROR e STOP: versão, conexões, tempo de load e unload.
`EVENT` com `event_type` livre registra fato de negócio (`kit_claimed`, `event_joined`) com detalhe em `context`.
Fila em memória limitada, flush assíncrono a cada N segundos ou N entradas, um INSERT em lote por flush.
Fila cheia descarta o mais antigo e conta o descarte; nunca bloqueia o tick nem cresce sem limite.
Banco fora do ar: console apenas, com WARN único; falha ao gravar log não gera novo log no banco.
Evento de alta frequência (movimento, tick) não vai ao banco; diagnóstico fino fica em debug no console.
`context` não carrega IP, senha, token nem texto livre do jogador sem limite de tamanho.
Retenção da tabela é definida por ops (partição por data ou expurgo agendado); o plugin não apaga logs.

## Fontes

- [HikariCP](https://github.com/brettwooldridge/HikariCP).
- [MySQL GET_LOCK](https://dev.mysql.com/doc/refman/8.4/en/locking-functions.html).
- [MariaDB Connector/J](https://mariadb.com/docs/connectors/mariadb-connector-j/).
