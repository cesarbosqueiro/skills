# Matriz de versões

Este arquivo envelhece a cada drop do Minecraft. Revalidar contra as notas do Paper antes de usar qualquer linha.
Consulta registrada em 2026-10-23.

## Estado observado

| Versão | Situação no Paper | Ponto de atenção |
| --- | --- | --- |
| 26.4 | Planejada | Fusão da maior parte das configs Bukkit, Spigot e Paper num lugar só |
| 26.3 | API publicada na doc oficial | Data Components quase todo sem `@Experimental` |
| 26.2 | Estável | Adventure 5, cama deixou de ser block entity |
| 26.1 | Estável | Versionamento por ano, jars sem ofuscação, novo layout de mundo, Java 25 obrigatório |
| 1.21.11 | Legado | Último da série `1.x`; suporte só com ADR, pois Adventure 4 diverge da 26.2 |

Mínimo padrão de plugin novo: 26.2 (`api-version: "26.2"`). Alvo de teste: a última estável do Paper.

Versão nova de Minecraft não entra em produção antes de o Paper marcá-la como estável.
Upgrade de mundo para 26.1 e 26.2 é sem volta; backup e janela de manutenção são pré-requisito.

## Esquema de versão

- Minecraft usa `ano.drop.hotfix`: `26.1`, `26.1.2`, `26.2`.
- Artefato Paper: `<mc>.build.<build>-<status>`, por exemplo `26.1.2.build.23-alpha`.
- Gradle segue o último build com `<mc>.build.+`. Sem `build`, `26.1.+` pode resolver para versão quebrada.
- Comparar versão por API (`ServerBuildInfo`) com parser que aceita `1.21.11` e `26.x`; nunca por prefixo `1.`.
- Compilar contra a menor versão suportada e testar na maior; código que só compila na maior não é retrocompatível.

## Mudanças que quebram plugin

| Mudança | Versão | Regra |
| --- | --- | --- |
| Jars sem ofuscação, remapper do Paper removido | 26.1 | Internals por reflection quebram; só API pública |
| Dimensões em `world/dimensions/minecraft/<dimensão>/` | 26.1 | Nunca montar caminho de pasta de mundo à mão |
| `WorldInfo#getName` obsoleto | 26.1 | Identificar mundo por `getKey()` em chave Redis e coluna SQL |
| Relógio por mundo (`time.affects-all-worlds`) | 26.1 | Não supor horário global da instância |
| Adventure 5 remove API deprecada | 26.2 | `BookMeta` sem `Book`; `ClickEvent` e `HoverEvent` deprecados saíram |
| Cama não guarda `PersistentDataContainer` | 26.2 | PDC de bloco só em block entity estável |
| `PlayerAnimationEvent` deprecado | 26.3 | Usar `PlayerArmSwingEvent` |
| `PotionBrewer` deprecado | 26.3 | Usar `BrewingRecipe` |

Código que compila contra 1.21.11 e usa API deprecada do Adventure 4 quebra em runtime na 26.2.
Por isso a matriz suportada declara o par mínimo e máximo, e o CI compila contra o mínimo e testa contra o máximo.

## APIs novas úteis para network

| API | Versão | Uso |
| --- | --- | --- |
| `PlayerCommonConnection#getClientBrandName` | 26.2 | Detectar cliente modificado sem canal de plugin |
| Registry `TRIM_MATERIAL` e `TRIM_PATTERN` | 26.2 | Conteúdo custom no bootstrap |
| `Entity#getRemovalReason` | 26.3 | Auditoria de entidade removida e anti-dupe |
| `EntityConstructEvent` | 26.3 | Bloquear golem e Wither por padrão de blocos |
| `EntityCollideWithEntityEvent` | 26.3 | Controlar empurrão em lobby e evento |
| `PlayerCodeOfConductSendEvent` | 26.3 | Regras da network exibidas nativamente na entrada |
| `Player#postEffects` | 26.3 | Efeito de tela por jogador em evento |
| `WorldCreator#forcedSpawnPosition` | 26.1 | Mundo de evento criado sem busca de spawn |
| `unsupported-settings.ticking.chunks` e `blockEntities` | 26.1 | Lobby sem tick de chunk e block entity |

## Java

| Versão | Situação | Uso |
| --- | --- | --- |
| 25 | LTS, mínimo do Minecraft 26.1 | Base de compilação e produção |
| 26 | Não-LTS, março de 2026 | Não usar como base; JEP 500 avisa mutação de `final` por reflection |
| 27 | Não-LTS, setembro de 2026 | G1 default em todo ambiente, compact object headers por default |

Preview e incubator nunca entram em produção: structured concurrency, lazy constants e Vector API seguem preview.

## Fontes

- [Paper 26.1](https://papermc.io/news/26-1/).
- [Paper 26.2](https://papermc.io/news/26-2).
- [Paper 26.3](https://papermc.io/news/26-3).
- [Paper project setup](https://docs.papermc.io/paper/dev/project-setup/).
- [JDK 26 na InfoQ](https://www.infoq.com/jdk26/news).
- [Java 27 na InfoQ](https://infoq.com/news/2026/09/java27-released).
