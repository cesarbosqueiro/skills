# Java moderno e otimizado

Java 25 LTS é a linguagem. Usar recurso novo quando ele elimina uma classe de bug ou custo medido, não por novidade.

## Modelagem

`record` para modelo, DTO de payload, chave composta e resultado; componentes validados no construtor compacto.
`sealed interface` com `record` para variantes fechadas: mensagem de pub/sub, resultado de resgate, estado de partida.
`switch` com pattern matching exaustivo sobre a variante; sem `default` que esconda variante nova.
Construtor com corpo flexível (JEP 513) valida e normaliza argumentos antes de `this(...)` ou `super(...)`.
`enum` para vocabulário fixo persistido por nome estável, nunca por `ordinal()`.
`Optional` só em retorno de consulta que pode não achar; nunca em campo, parâmetro ou coleção.
Nulidade é explícita com JSpecify: pacote `@NullMarked` e `@Nullable` só onde ausência é contrato.
Coleção exposta é imutável (`List.copyOf`, `Map.copyOf`); classe não devolve a coleção interna mutável.
Sequenced collections (`getFirst`, `reversed`) no lugar de índice manual e cópia invertida.
`var` quando o tipo está visível no lado direito; tipo explícito quando o nome sozinho não informa o contrato.

## Concorrência

Virtual threads executam I/O bloqueante de JDBC e chamadas síncronas em executor próprio do plugin.
Desde o JDK 24 (JEP 491) `synchronized` não prende a carrier thread; escolher o lock pela semântica, não por pinning.
Código nativo e inicialização de classe ainda prendem a carrier; contenção no mesmo lock continua serializando.
Virtual thread não é pool: limitar concorrência contra MySQL pelo pool do HikariCP e por `Semaphore` quando preciso.
Scoped Values (JEP 506) propagam contexto imutável, como correlação de transação, no lugar de `ThreadLocal`.
`ThreadLocal` em thread de pool sobrevive ao plugin e vaza classloader no reload; não usar.
`CompletableFuture` sempre recebe executor explícito; `*Async` sem executor cai no common pool compartilhado.
Estado compartilhado: imutável, confinado a uma thread ou em `ConcurrentHashMap` com operação atômica.
Check-then-act usa `compute`, `computeIfAbsent`, `merge` ou `putIfAbsent`; `get` seguido de `put` é race.
`AtomicLong`, `LongAdder` para contador quente; `volatile` só para publicação de referência imutável.
Structured concurrency, lazy constants e Vector API são preview ou incubator; proibidos em produção.

## Alocação e hot path

Hot path é listener de alta frequência, task por tick e serialização de payload; fora dele, clareza vence micro-ganho.
Não alocar em hot path o que é idêntico entre chamadas: `Component`, `ItemStack`, `NamespacedKey`, `Pattern`.
MiniMessage é parseado uma vez no load; variação entra por `TagResolver` no envio.
`NamespacedKey` e `DataComponentType` ficam em constantes da classe que os usa.
Stream é aceitável fora do hot path; no hot path, laço simples sem boxing e sem lambda capturando estado.
Boxing em mapa quente (`Map<UUID, Integer>`) é custo real; medir antes de trocar por coleção primitiva.
Fastutil existe no runtime do Paper, mas não é API pública; depender dele exige shade e relocação próprios.
`String.format` e concatenação em log de debug ficam atrás do nível ativo; SLF4J usa placeholder `{}`.
Reflection, proxy dinâmico e `MethodHandle` não entram em hot path nem substituem API pública.
Serialização de payload usa formato fixo (JSON com record mapeado ou binário versionado), sem reflection por mensagem.

## Memória

Cache tem dono, limite de tamanho, TTL e caminho de limpeza; mapa estático que só cresce é vazamento.
Mapa por jogador limpa no `PlayerQuitEvent`; em network o jogador sai de cada servidor muitas vezes por sessão.
Referência a `Player`, `World` ou `Entity` não fica guardada além do evento; guardar `UUID` e `Key` e resolver de novo.
Listener, task e callback registrados por objeto dinâmico são removidos quando o objeto morre.
`WeakReference` não substitui ciclo de vida explícito; usar só quando a vida do objeto é de outro dono.

## Runtime e JVM

Flags de JVM são decisão de operação da network, não do plugin; plugin não exige flag para funcionar.
G1 com as flags recomendadas pelo Paper é o padrão até 12 GB de heap; ZGC generacional é opção medida acima disso.
Compact object headers (JEP 519) e cache AOT (JEP 514 e 515) reduzem heap e startup; adotar por medição de ops.
JEP 500 (JDK 26) avisa e depois bloqueia mutação de campo `final` por reflection; não depender disso.
Diagnóstico de produção usa spark e JFR; profiler de evento de alocação acompanha qualquer suspeita de GC.

## Fontes

- [JEP 491](https://openjdk.org/jeps/491).
- [JEP 506](https://openjdk.org/jeps/506).
- [JEP 513](https://openjdk.org/jeps/513).
- [JEP 519](https://openjdk.org/jeps/519).
- [JSpecify](https://jspecify.dev/docs/user-guide/).
- [spark](https://spark.lucko.me/docs).
