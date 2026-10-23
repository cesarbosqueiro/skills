# Triagem de plugin

Triagem é obrigatória antes de qualquer código de plugin novo ou feature que crie tabela, chave Redis, comando ou GUI.
Ela entrega três coisas: o que já existe para reaproveitar, todos os requisitos fechados e o plano de construção.
Nenhuma classe é escrita antes de o usuário aprovar o documento de triagem.

## Etapa 1: varredura do repositório

Varrer o workspace e os repositórios internos conhecidos antes de perguntar qualquer coisa ao usuário.

1. Localizar o core: módulo, plugin ou dependência `craftwar-core` (ou `core-api`) no build, catálogo e `depend`.
2. Listar os plugins internos: pacotes `com.craftwar.*`, `settings.gradle.kts`, `plugin.yml` e jars em `libs/`.
3. Procurar abstrações prontas por capacidade, conforme a tabela abaixo.
4. Ler a API pública de cada candidato antes de concluir que serve; nome parecido não é contrato igual.
5. Registrar cada capacidade com uma de três situações: no core, em outro plugin, inexistente.

| Capacidade | Onde procurar |
| --- | --- |
| Pool SQL, migração, transação | `DataSource`, `HikariConfig`, `Migration`, `schema_version`, `TransactionRunner` |
| Cache, lock, barramento, handoff | `NetworkLock`, `NetworkCache`, `NetworkBus`, `Handoff`, `RedisClient`, `SET NX` |
| Livro de entregas e anti-dupe | `Delivery`, `Ledger`, `PENDING`, `DELIVERED`, UUID em `PersistentDataContainer` |
| Tradução | `lang/`, `Translator`, `MessageKey`, `MiniMessage` |
| Configuração tipada | `ConfigLoader`, `record` de config, `network_config` |
| Telemetria | `craftwar_plugin_logs`, `Telemetry`, `CraftWarLogger` |
| GUI e dialog base | biblioteca de inventário, `Dialog.create`, fábrica de botões |
| Integrações | adapters de PlaceholderAPI, LuckPerms, Vault, ViaVersion |

Comando de partida, ajustado ao workspace:

```sh
rg -l -i "craftwar-core|NetworkLock|TransactionRunner|lang/" --glob "*.{java,kts,toml,yml}"
```
Resultado sem acesso a um repositório citado pelo usuário é registrado como não varrido, nunca como inexistente.

## Etapa 2: decisão de reaproveitamento

- No core: usar a API do core. Reimplementar no plugin é defeito bloqueante.
- Em outro plugin: não copiar. Propor ao usuário mover para o core antes, ou registrar dívida explícita.
- Inexistente e genérico (vale para mais de um plugin): propor como item do core, conforme core.md.
- Inexistente e específico da feature: implementar no plugin.

Cada proposta de mudança no core vira pergunta na etapa 3; o agente não altera o core sem aprovação.

## Etapa 3: requisitos pela caixa de diálogo

Abrir a ferramenta de pergunta do agente (`AskUserQuestion` no Claude Code) em rodadas de até quatro perguntas.
Cada pergunta tem opções concretas, a recomendada primeiro, e efeito da escolha na descrição.
Não perguntar o que a varredura ou o pedido já respondem; registrar a fonte de cada resposta.
Repetir rodadas até não restar requisito aberto que mude código, schema, chave, permissão ou texto.

| Rodada | Requisitos a fechar |
| --- | --- |
| Escopo | objetivo, servidores onde roda, um plugin ou vários, o que fica fora |
| Dados de network | o que o jogador vê igual em todo servidor, retenção, volume esperado |
| Sincronização | o que exige lock, o que propaga por evento, comportamento com Redis fora |
| Entregas e limites | o que é entregue, limites por jogador, cooldown, reentrega após rollback |
| UI | GUI, dialog ou comando; telas na grade de gui.md, fluxo, confirmação, clientes antigos |
| Mensagens | avisos de chat e tom de cada um, o que vai para action bar, avisos que esperam a tela fechar |
| Comandos e permissões | árvore de comandos, aliases, permissões, quem é admin |
| Tradução e textos | idiomas, tom, textos de erro, placeholders, som por ação |
| Configuração | o que é local, o que é da network e quem altera |
| Integrações | PlaceholderAPI, LuckPerms, economia, ViaVersion e o comportamento quando faltam |
| Não funcionais | versão mínima, carga esperada, auditoria, prazo |
| Core | itens propostos para o core: incluir agora, depois, ou manter local |

## Etapa 4: documento de triagem

Gerar `docs/triage/<plugin>.md` no projeto a partir de [assets/triage-template.md](assets/triage-template.md).
O documento define como tudo será feito: pacotes, classes, tabelas, chaves, canais, permissões e chaves de tradução.
Cada decisão estrutural (core ou local, dialog ou inventário, versão mínima) gera ADR com o template do pacote.
Apresentar o resumo ao usuário e pedir aprovação pela caixa de diálogo; mudança pedida atualiza o documento.
Requisito que surgir durante a implementação volta para a triagem antes do código.
