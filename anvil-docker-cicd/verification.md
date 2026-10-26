# Verificação

Cada item abaixo tem comando e resultado esperado. Item não executado é não verificado, não aprovado.

## Local, sem daemon

```sh
docker compose -f docker-compose.yml --env-file .env.example config --quiet
docker compose -f deploy/docker-compose.prod.yml --env-file .env.example config --quiet
docker run --rm -i hadolint/hadolint:v2.15.1 hadolint --config .hadolint.yaml - < Dockerfile
docker run --rm -v "$PWD:/mnt" koalaman/shellcheck:v0.11.0 deploy/deploy.sh
```

O `config` precisa terminar com exit 0. As duas últimas linhas exigem daemon apenas para baixar a ferramenta.

## Imagem

| Verificação | Comando | Esperado |
| --- | --- | --- |
| Alvos constroem | `docker build --target dev .`, `--target test`, `--target prod` | exit 0 nos três |
| Testes passam | `docker compose --profile test run --rm test` | exit 0 |
| Não root | `docker inspect -f '{{.Config.User}}' <prod>` | `app`, `10001` ou `nonroot:nonroot` |
| Sem ferramenta de build | `docker run --rm --entrypoint sh <prod> -c 'command -v gcc git composer'` | nada |
| Sem segredo | `trivy image --scanners secret <prod>` | zero achados |
| Vulnerabilidades | `trivy image --severity CRITICAL,HIGH --ignore-unfixed --exit-code 1 <prod>` | exit 0 |
| Parada ordenada | `docker stop -t 30 <container>`, depois `docker inspect -f '{{.State.ExitCode}}'` | 0 ou 143 |

Em distroless, a checagem de ferramenta vira `docker run --rm <prod> --help` mais inspeção do SBOM.

## Compose de dev

1. `cp .env.example .env` e `docker compose up --build -d --wait`.
2. `curl -fsS http://127.0.0.1:8080/healthz` responde 200.
3. Editar um arquivo do app e conferir o reload no log de `docker compose logs app`.

## Pipeline

- PR ou MR de teste com Dockerfile quebrado: `lint` falha.
- Dependência com CVE HIGH corrigível: `scan-image` falha.
- Tag `v0.0.1-rc1`: nenhum publish e nenhum deploy.
- Tag `vX.Y.Z`: imagem publicada com `X.Y.Z`, `X.Y`, `sha-*`, SBOM, proveniência e assinatura verificável.

## Deploy

1. Primeiro deploy por tag: `releases.log` com resultado `ok` e domínio com TLS válido.
2. Release com healthcheck forçado a falhar: rollback automático, versão anterior servindo e job vermelho.
3. `deploy.sh rollback` manual volta para a release anterior e registra no log.
4. `docker compose ps` mostra todos os serviços `healthy` e nenhum container com porta publicada além do Traefik.
