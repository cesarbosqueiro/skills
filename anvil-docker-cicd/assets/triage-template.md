# Triagem de entrega: <projeto>

- Data:
- Responsável:
- Provedor Git: GitHub ou GitLab
- Estado: rascunho, aprovado

## Stack e runtime

| Item | Valor | Fonte |
| --- | --- | --- |
| Stack | Node, Laravel, Go ou frontend estático | manifesto |
| Versão de runtime | | `engines`, `composer.json`, `go.mod` |
| Package manager e lockfile | | |

## Processos

| Processo | Comando de produção | Porta | Parada ordenada | Healthcheck |
| --- | --- | --- | --- | --- |
| HTTP | | 8080 | | `/healthz` |

## Dependências de IO

| Dependência | Na VPS ou gerenciada | Versão | Backup |
| --- | --- | --- | --- |

## Comparação com o padrão

| Item de layout.md | Situação | Ação |
| --- | --- | --- |
| Dockerfile com seis estágios | conforme, divergente ou ausente | |
| docker-compose.yml de dev | | |
| deploy/docker-compose.prod.yml | | |
| Pipeline em pastas por estágio | | |
| Rota `/healthz` | | |
| SIGTERM tratado | | |

## Requisitos fechados

| Pergunta | Resposta | Fonte |
| --- | --- | --- |
| Domínio público | | |

## Desvios aprovados

Cada desvio tem ADR em `docs/adr/`.

## Plano

1. ⬜
