# Configuração, mensagens e permissões

Configuração local define conexão, identidade e comportamento do servidor. Comportamento comum à network fica no
MySQL, conforme a seção de configuração compartilhada em network.md.

## Arquivos

Um arquivo por responsabilidade; nada de `config.yml` gigante misturando banco, Redis e comportamento.

| Arquivo | Conteúdo |
| --- | --- |
| `config.yml` | `server-id`, comportamento local, intervalos, `debug` |
| `database.yml` | host, banco, usuário, senha, pool e timeouts do MySQL |
| `redis.yml` | host, porta, senha, TLS, timeouts e prefixo da network |
| `lang/<locale>.yml` | todo texto e som ao jogador e todo alerta de console, por chave, em MiniMessage |
| `permissions.yml` | lista completa de permissões com descrição, para cadastro no LuckPerms |

Referências comentadas em [assets/config/](assets/config/).
MySQL e Redis não têm `enabled: false` em produção; sem conexão válida o plugin desabilita com erro claro.
Servidor de teste isolado usa os mesmos arquivos apontando para MySQL e Redis locais.

## Qualidade do YML

YML é interface do administrador: toda chave tem comentário dizendo o que faz, unidade e efeito de mudar.
Valor default é seguro para produção; senha nunca tem default real.
Exemplo acompanha formato não óbvio (duração, lista de mundos, MiniMessage).
Unidade aparece no nome da chave: `timeout-ms`, `cooldown-seconds`, `max-pool-size`.
Chave nova entra com default e é adicionada ao arquivo existente do servidor sem apagar comentário nem valor.

## Carregamento

Cada arquivo tem classe de load em `config/` que devolve um `record` validado e imutável.
Erro aponta arquivo, chave, valor recebido (exceto segredo) e o formato esperado.
Config inválida no boot desabilita a feature afetada com WARN; erro de conexão desabilita o plugin.
Comando `/<plugin> reload` relê os YMLs, valida tudo e aplica atomicamente; inválido mantém o anterior.
Reload não reconecta MySQL nem Redis; mudança de conexão exige restart do plugin, avisado no comando.
Código lê o `record` atual por referência imutável trocada de uma vez; nunca lê `FileConfiguration` em runtime.

## Tradução

Todo YML e arquivo de tradução é UTF-8 sem BOM, lido com charset explícito (encoding.md).
Todo plugin tem `lang/pt_BR.yml` como idioma default, empacotado no jar e copiado na primeira inicialização.
Idioma adicional é outro arquivo com as mesmas chaves (`lang/en_US.yml`); a lista ativa fica em `config.yml`.
Nenhum texto visível fica no código: jogador, GUI, dialog, comando, erro e alerta de console usam chave.
Chave é hierárquica e estável: `<grupo>.<contexto>.<evento>`, por exemplo `player.claim.success`.
Texto de chat não leva cor nem prefixo: tom e formato vêm de chat.md; destaque usa a tag `<hl>`.
Texto de GUI (título, nome, lore) segue as cores de estado de gui.md.

| Grupo | Conteúdo |
| --- | --- |
| `player` | mensagens de ação ao jogador, com som e title quando houver |
| `gui` | títulos, nomes e lore de botões, textos de dialog |
| `command` | uso, argumento inválido, sem permissão, ajuda |
| `error` | falhas mostradas ao jogador: degradado, timeout, erro genérico |
| `console.load` | alertas de inicialização: idioma carregado, chave ausente, config inválida, conexão |
| `console.error` | erros de runtime no console, com placeholders de contexto |

Chaves usadas no código vêm de um `enum` `MessageKey` por plugin; string solta de chave é proibida.
Cada chave documenta seus placeholders num comentário acima dela, no próprio arquivo.
Locale do jogador vem de `Player#locale()`; idioma inexistente cai no default configurado.
Console usa `console-locale` de `config.yml`, com default `pt_BR`.

Validação no load, antes de registrar comandos e listeners:

1. Ler o arquivo default embutido no jar como referência de chaves.
2. Chave ausente no arquivo do servidor: WARN `console.load.missing-keys` com a lista, usando o texto do jar.
3. Chave desconhecida: WARN `console.load.unknown-keys` com a lista; a chave é ignorada.
4. MiniMessage inválido: ERROR `console.load.invalid-format` com arquivo e chave; usa o texto do jar.
5. Placeholder exigido ausente no texto: WARN `console.load.missing-placeholder` com chave e placeholder.
6. Resumo INFO `console.load.summary` com idiomas carregados, total de chaves e total de alertas.

Arquivo default embutido é a última linha de defesa: plugin nunca mostra chave crua nem fica sem texto.
Alerta de load do próprio sistema de tradução usa texto do arquivo embutido, já que o do servidor pode estar quebrado.
Texto é parseado uma vez no load e trocado de forma atômica no reload; placeholder entra por `TagResolver`.
Placeholder de PlaceholderAPI é resolvido só quando o plugin está presente; ausência mostra o texto sem quebrar.
Referência em [assets/lang/pt_BR.yml](assets/lang/pt_BR.yml).

## Permissões

Formato `craftwar.<plugin>.<ação>`: `craftwar.kits.claim`, `craftwar.kits.admin.reload`.
Toda ação sensível tem permissão própria; grupo administrativo fica sob `craftwar.<plugin>.admin.*`.
Permissão default é a mínima; ação de jogador comum declara `default: true` explicitamente no manifesto.
LuckPerms API entra atrás de interface própria quando a feature precisa de contexto ou meta, não para `hasPermission`.
Permissão por servidor usa contexto `server` do LuckPerms, não código que compara `server-id`.

## Fontes

- [Configurate e YAML no Paper](https://docs.papermc.io/paper/dev/plugin-configurations/).
- [LuckPerms API](https://luckperms.net/wiki/Developer-API).
- [PlaceholderAPI](https://wiki.placeholderapi.com/developers/using-placeholderapi/).
