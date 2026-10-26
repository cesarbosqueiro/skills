# Layout padrão

Todo projeto tem a mesma árvore, os mesmos nomes e os mesmos comandos. Quem conhece um projeto opera todos.

## Árvore

```text
.
├── Dockerfile                  estágios base, deps, dev, build, test, prod
├── .dockerignore               contexto mínimo; nega .git, .env, node_modules, vendor
├── docker-compose.yml          desenvolvimento local e testes de integração (profile test)
├── .env.example                todas as variáveis, comentadas; copiado para .env em dev
├── .hadolint.yaml              regras do lint de Dockerfile
├── renovate.json               digest de imagem base, SHA de action, versões de ferramenta
├── docker/                     arquivos copiados para dentro das imagens (nginx, php.ini, fpm)
├── deploy/
│   ├── docker-compose.prod.yml produção: só `image:`, nunca `build:`
│   └── deploy.sh               executado na VPS pelo pipeline
├── .github/                    GitHub: workflows/ci.yml, actions/<estágio>/<etapa>/, image-targets.json
└── .gitlab-ci.yml + ci/        GitLab: ci/templates/ e ci/<estágio>/<etapa>.yml
```

Um projeto usa `.github/` ou `.gitlab-ci.yml`, nunca os dois. Estrutura do pipeline em [pipeline.md](pipeline.md).
Arquivo Compose sempre começa com `docker-compose`: `docker-compose.yml` e `docker-compose.prod.yml`.

Arquivos ficam nesses caminhos exatos. Pipeline, script e documentação contam com eles.
`docker/` é entrada de build; `deploy/` é o que vai para a VPS. Nada de `deploy/` é copiado para a imagem.

## Estágios do Dockerfile

| Estágio | Parte de | Conteúdo | Uso |
| --- | --- | --- | --- |
| `base` | imagem de runtime | SO mínimo, usuário `app` UID 10001, pacotes de runtime | base de `dev` e `prod` |
| `deps` | ferramenta da stack | dependências de produção com cache de BuildKit | copiado para `prod` |
| `dev` | `base` ou ferramenta | dependências de dev, reload, código por bind mount | `docker-compose.yml` |
| `build` | ferramenta da stack | código e build de produção | origem dos artefatos |
| `test` | `build` ou `dev` | dependências de dev, lint e testes como comando | CI e `--profile test` |
| `prod` | `base` ou distroless | só artefatos de `build` e `deps`, usuário não root | registry |

O último estágio do arquivo é `prod`, para que `docker build .` sem `--target` produza a imagem de produção.
Go e frontend estático não têm `deps` separado; o binário ou o `dist/` sai de `build`.

## Convenções fixas

- Container HTTP escuta em `0.0.0.0:8080`; porta abaixo de 1024 exigiria root.
- Rota de saúde é `GET /healthz`: 200 quando atende, 503 quando uma dependência obrigatória falha.
- Nome de imagem: `<registry>/<namespace>/<projeto>`; imagem auxiliar recebe sufixo de caminho, como `/web`.
- Serviços no Compose: `app` (HTTP), `web` (Nginx do Laravel), `queue`, `scheduler`, `db`, `redis`.
- Volumes nomeados `<serviço>-data`; rede de projeto `internal`; rede compartilhada do Traefik `proxy`.
- Diretório na VPS: `/opt/apps/<projeto>`; Traefik em `/opt/traefik`.

## Variáveis comuns

| Variável | Onde | Finalidade |
| --- | --- | --- |
| `APP_ENV` | runtime | `development`, `test` ou `production` |
| `APP_PORT` | runtime | sempre 8080 no container |
| `APP_DOMAIN` | deploy | host público usado na regra do Traefik |
| `IMAGE_REF` | deploy | imagem com digest, `registry/projeto@sha256:...`, escrita pelo pipeline |
| `LOG_LEVEL` | runtime | `info` em produção |

Variável de build-time é pública por definição: entra por `ARG` e fica gravada na imagem.
Segredo nunca é `ARG` nem `ENV` no Dockerfile; em build usa `--mount=type=secret`, em runtime vem do `.env`.

## Comandos de uso diário

```sh
cp .env.example .env
docker compose up --build
docker compose --profile test run --rm test
docker build --target prod -t projeto:local .
```

Os mesmos quatro comandos valem para qualquer stack. Diferença de stack fica dentro do Dockerfile.
