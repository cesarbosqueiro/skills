# Triagem de containerização e entrega

Triagem é obrigatória antes de criar ou trocar Dockerfile, Compose, pipeline ou deploy de um projeto.
Ela entrega o inventário do que existe, os requisitos fechados e a lista de desvios do padrão.
Nenhum arquivo é escrito antes de o usuário aprovar o documento de triagem.

## Etapa 1: varredura do repositório

Varrer o workspace antes de perguntar qualquer coisa ao usuário.

1. Identificar a stack pelo manifesto: `package.json`, `composer.json`, `go.mod`, `vite.config.*`, `next.config.*`.
2. Fixar versão de runtime pelo projeto: `engines`, `.nvmrc`, `require.php`, diretiva `go`, `packageManager`.
3. Listar processos: servidor HTTP, worker, scheduler, migração, build de assets e CLI usados em produção.
4. Listar dependências de IO pelo código e pela config: banco, Redis, fila, storage, SMTP, APIs externas.
5. Ler Dockerfile, Compose, `.gitlab-ci.yml`, `.github/workflows/` e scripts de deploy existentes.

| Capacidade | Onde procurar |
| --- | --- |
| Healthcheck | rotas `health`, `ready`, `up`, `/healthz`; `artisan` `health`; handler em Go |
| Variáveis de ambiente | schema de env, `.env.example`, `config/*.php`, `os.Getenv`, `import.meta.env` |
| Migração | `migrations/`, `database/migrations`, `artisan migrate`, `goose`, `migrate`, `typeorm migration` |
| Parada ordenada | `SIGTERM`, `process.on`, `signal.NotifyContext`, `queue:work --stop-when-empty` |
| Assets públicos | `public/`, `dist/`, `build/`, `vite build`, `npm run build` |

```sh
rg -l -i "SIGTERM|healthz|/health|migrate|process\.env|os\.Getenv|env\(" --glob "!**/vendor/**" \
  --glob "!**/node_modules/**"
```

Repositório citado e não acessível é registrado como não varrido, nunca como inexistente.

## Etapa 2: comparação com o padrão

Para cada item de [layout.md](layout.md), registrar uma de três situações: conforme, divergente, ausente.
Divergência só permanece se houver motivo técnico registrado em ADR; caso contrário vira tarefa de ajuste.
Projeto sem healthcheck ou sem parada ordenada recebe a tarefa no código da aplicação antes do deploy.

## Etapa 3: requisitos pela caixa de diálogo

Abrir a ferramenta de pergunta do agente (`AskUserQuestion` no Claude Code) em rodadas de até quatro perguntas.
Cada pergunta tem opções concretas, a recomendada primeiro, e o efeito da escolha na descrição.
Não perguntar o que a varredura, o pedido ou o padrão já respondem; registrar a fonte de cada resposta.

Itens que normalmente exigem pergunta:

- Provedor Git do projeto (GitHub ou GitLab) e nome do repositório no registry.
- Domínio público, subdomínios e se há rota sem TLS (não deve haver).
- Serviços de dados: gerenciados fora da VPS ou containers no mesmo Compose de produção.
- Política de backup do volume de banco quando ele roda na VPS.
- Processos extras de produção: worker, scheduler, websocket, quantidade de réplicas na VPS.

## Etapa 4: documento e aprovação

Preencher [assets/triage-template.md](assets/triage-template.md) no repositório em `docs/delivery/triagem.md`.
Desvio aprovado vira ADR em `docs/adr/`. Implementar só depois do aceite explícito do usuário.
