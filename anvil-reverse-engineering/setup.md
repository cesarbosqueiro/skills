# Conexão do REA ao Claude Code e ao Codex

Abstração do `npx rea-agents@latest setup` para os dois agentes usados aqui. O setup oficial faz três coisas:

1. Registra um servidor MCP stdio chamado `rea` com o comando fixado `npx -y rea-agents@<versão> mcp`.
2. Instala a skill `reverse-engineer-anything` em `~/.agents/skills/` (aqui é dispensada com `--no-skill`).
3. Opcionalmente instala o Hopper (`--install-hopper`); nunca instala Node, Java, Ghidra, IDA, JADX ou Binwalk.

Toda escrita tem backup `<arquivo>.rea.backup`, gravação atômica e releitura; falha restaura o original.

## Onde o registro fica

| Agente | `--client` | Arquivo | Entrada |
| --- | --- | --- | --- |
| Claude Code | `claude_code` | `$CLAUDE_CONFIG_DIR/.claude.json` ou `~/.claude.json` | `mcpServers.rea` |
| Codex | `codex` | `$CODEX_HOME/config.toml` ou `~/.codex/config.toml` | `[mcp_servers.rea]` |

Formato gerado no Claude Code:

```json
{ "mcpServers": { "rea": { "command": "npx", "args": ["-y", "rea-agents@6.1.0", "mcp"] } } }
```

Formato gerado no Codex (`startup_timeout_sec` só existe no Codex):

```toml
[mcp_servers.rea]
command = "npx"
args = ["-y", "rea-agents@6.1.0", "mcp"]
startup_timeout_sec = 30
```

Variáveis de provedor já exportadas no shell (ex.: `GHIDRA_INSTALL_DIR`) entram como `env` da entrada.

## Procedimento

Executar só quando as ferramentas `rea` estão ausentes ou o registro está desatualizado.

1. Diagnosticar sem escrever: `npx -y rea-agents@latest doctor --client claude_code --json`
   (no Codex, `--client codex`). Sem saber o agente: `doctor --json`.
2. Classificar a causa pela saída:
   - registro ausente, malformado ou de versão antiga → reparar (passo 3);
   - registro alinhado mas sem ferramentas na sessão → só reiniciar o agente (passo 5);
   - provedor ausente → afeta só alvos nativos; JavaScript e .NET estáticos seguem sem ele.
3. Gerar o plano: `npx -y rea-agents@latest setup --client claude_code --client codex --no-skill --dry-run --json`.
   Mostrar ao usuário os `plannedActions`: arquivo alvo, operação (`create`/`update`) e comando registrado.
4. Com aprovação explícita, aplicar o mesmo escopo trocando `--dry-run` por `--yes`.
   `--install-hopper` só com pedido separado e explícito.
5. Pedir ao usuário que reinicie o agente. Confirmar que as ferramentas `rea` aparecem antes de continuar.
   Continuando ausentes: ler o erro de inicialização MCP do agente em vez de repetir o setup.

## Registro manual

Quando o setup não puder escrever no arquivo, registrar pela CLI do agente com a versão fixada:

```bash
claude mcp add --scope user rea -- npx -y rea-agents@6.1.0 mcp
codex mcp add rea -- npx -y rea-agents@6.1.0 mcp
```

## Provedores de análise nativa

- Hopper: macOS/Linux; o REA o inicia sob demanda. Primeira execução no macOS pode pedir modo demo ou licença.
- Ghidra 12.1.x: `GHIDRA_INSTALL_DIR` apontando para a release extraída; binários grandes:
  `REA_GHIDRA_STARTUP_TIMEOUT_MS`.
- IDA: `REA_IDA_MCP_CONFIG` com o JSON do registro `ida-pro-mcp` existente.
- Android: `REA_JADX_MCP_JAR` (JADX MCP 0.7.1) e Java 17+ via `JAVA_HOME`; validado em Linux.
- Checar um provedor: `npx -y rea-agents@latest doctor --provider ghidra --json`.

Definir a variável no shell e rodar o setup de novo para gravá-la no registro; não editar o arquivo à mão.

## Manutenção

- Atualizar: repetir o passo 3 com `@latest`; o setup troca a versão fixada no registro.
- Remover: `npx -y rea-agents@latest uninstall` (com `--purge-data` apaga caches). Confirmar antes.
- Sem MCP, a CLI funciona direto: `npx -y rea-agents@latest analyze-javascript-application /caminho/abs --json`.
