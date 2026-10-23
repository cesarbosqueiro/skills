# Codebase do plugin

## Pacotes

Namespace `com.craftwar.<plugin>`; o nome do plugin diz o que ele faz: `kits`, `eventqueue`, `economy`.
A árvore abaixo é ponto de partida; criar pasta só quando houver classe que pertence a ela.

```text
com.craftwar.<plugin>/
  <Nome>Plugin.java      bootstrap: lê config, monta dependências, registra e desmonta; sem regra de negócio
  domain/                records, sealed interfaces, regras puras e erros de domínio; sem import de Bukkit
  application/           casos de uso: validam, coordenam repository, sync e entrega; retornam resultado tipado
  command/               árvores Brigadier; convertem argumento e chamam caso de uso
  listener/              listeners finos: filtram cedo, extraem contexto e delegam
  gui/                   inventários e dialogs; renderizam estado e mandam ação ao caso de uso
  repository/            interfaces de persistência das tabelas do plugin e implementação SQL sobre o core
  i18n/                  enum MessageKey com as chaves de lang/
  infrastructure/        só enquanto o core não oferecer: sync, config, telemetry, tradução
```

Dependência aponta para dentro: `command`, `listener` e `gui` dependem de `application`; `application` depende de
`domain`, de interfaces de `repository` e dos serviços do core. `domain` não importa Paper, Lettuce, JDBC nem Adventure.

## Bootstrap

`onEnable` executa em ordem: config, pool SQL, migração, Redis, repositories, casos de uso, comandos e listeners.
Falha de config, MySQL ou migração desabilita o plugin com log de causa; servidor continua de pé.
Wiring por construtor no bootstrap; classe não busca dependência em singleton estático nem em `getPlugin`.
`JavaPlugin` não é passado para domínio nem aplicação; só adapters que agendam ou registram recebem a instância.
`onDisable` desmonta em ordem inversa, conforme threading.md; plugin suporta enable após disable sem estado residual.
`/reload` do Bukkit não é suportado; recarga de configuração é comando próprio, conforme configuration.md.

## Manifesto

`plugin.yml` é o manifesto padrão: estável, com `api-version` igual à menor versão suportada.
`paper-plugin.yml` segue experimental na documentação do Paper; usar só quando bootstrap for necessário.
Bootstrap é necessário para Registry API (encantamento, trim, dialog registrado) e loader de bibliotecas.
Com `paper-plugin.yml`, comandos vêm de Brigadier, classloader é isolado e `join-classpath` é decisão explícita.
Plugin de terceiro (PlaceholderAPI, LuckPerms, Vault) é `softdepend`; ausência degrada a feature, não o boot.
Código que toca API de terceiro fica atrás de interface própria; implementação no-op quando o plugin falta.

## Comandos

Registrar com Brigadier em `LifecycleEvents.COMMANDS`; não usar `CommandExecutor` nem `commands:` no manifesto.
Argumento usa tipo nativo (`ArgumentTypes.player()`, inteiro com faixa) para falhar antes da lógica.
Permissão é checada no `requires` do nó e de novo no caso de uso; GUI e comando chegam pelo mesmo caso de uso.
Sugestão de tab-complete que consulta banco ou Redis lê cache em memória; nunca I/O síncrono em sugestão.
Alias configurável vem de `config.yml`; mudança de alias aplica no próximo ciclo de registro de comandos.

## Listeners

Primeira linha filtra o caso comum e retorna: mesmo bloco no movimento, mundo errado, jogador sem estado.
Handler sem necessidade não é registrado; feature desligada não deixa listener ativo.
`ignoreCancelled = true` quando o efeito não deve ocorrer em evento cancelado.
Prioridade é escolhida pela relação com outros plugins; `MONITOR` só lê, nunca cancela nem altera.
`AsyncPlayerPreLoginEvent` é o ponto de carga de dados do jogador; ele já roda fora do tick.
Listener de sistema dinâmico (partida, GUI) é desregistrado com `HandlerList.unregisterAll` ao terminar.

## Conteúdo data-driven

Encantamento, trim, dialog reutilizável e ajuste de conteúdo vanilla entram pela Registry API no bootstrap.
Conteúdo registrado não recarrega em runtime; mudança exige restart planejado do servidor.
Conteúdo custom não é simulado por lore ou nome; identidade de item custom fica no `PersistentDataContainer`.
Item novo usa Data Components (`ItemStack#setData`) para modelo, equipável e tooltip; `ItemMeta` para edição simples.
Data Components não promete compatibilidade entre versões; isolar a construção do item em uma fábrica testada.

## Core

Infraestrutura vem do core da network, conforme [core.md](core.md); o plugin não abre pool, cliente Redis nem
carregador de tradução próprio quando o core oferece o serviço.
Sem core disponível, sync, config, telemetria e tradução ficam sob `infrastructure/` com os nomes
de interface do core, para extração direta depois.
Plugin de feature não reimplementa lock, migração, tradução ou formato de payload já existente no core.

## Fontes

- [Brigadier no Paper](https://docs.papermc.io/paper/dev/command-api/basics/introduction/).
- [Paper plugins](https://docs.papermc.io/paper/dev/getting-started/paper-plugins/).
- [Registries](https://docs.papermc.io/paper/dev/registries/).
- [Data Components](https://docs.papermc.io/paper/dev/data-component-api/).
