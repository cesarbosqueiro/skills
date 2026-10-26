# Pipeline

Mesmo pipeline nos dois provedores: mesmos estágios, mesmos nomes de job, mesmos gatilhos.
Assets: [assets/github/](assets/github/) e [assets/gitlab/](assets/gitlab/).

## Estrutura: uma pasta por estágio, um arquivo por etapa

Cada etapa é isolada num arquivo próprio e herda só o que precisa de um template. Etapa nova é arquivo novo;
nenhum job tem passo copiado de outro.

Os dois provedores usam os mesmos nomes de estágio e de etapa:

- GitLab: `ci/<estágio>/<etapa>.yml`, com templates em `ci/templates/`.
- GitHub: `.github/actions/<estágio>/<etapa>/action.yml`, com templates em `.github/actions/setup/`.

| Estágio | Etapas |
| --- | --- |
| templates | GitLab: `rules`, `docker`, `tools`, `images`. GitHub: `setup/docker`, `registry`, `ssh`, `targets` |
| lint | `dockerfile`, `shell`, `compose`; `workflow` só no GitHub (actionlint) |
| test | `suite` |
| build | `image` |
| scan | `image`, `repository` |
| publish | `image`, `sign` |
| deploy | `verify`, `production`, `smoke`, `rollback` |

Herança no GitLab: job usa `extends: [<template de execução>, <template de regra>]`.
Cadeia de execução: `.docker-cli` → `.docker` (dind) → `.registry` (login) → `.buildx`; `.trivy`, `.cosign`, `.ssh`.
Listas como `before_script` são somadas com `!reference`, porque `extends` substitui listas em vez de juntar.
Regras: `.on-every-pipeline`, `.on-release-tag` e `.on-release-failure`. `.gitlab-ci.yml` só declara
`workflow`, `stages`, versões de ferramenta e `include` das pastas.

Herança no GitHub: o GitHub só lê workflows direto em `.github/workflows/`, então a divisão fica em composite
actions. Cada job de `ci.yml` faz checkout e chama uma action; a action chama a de `setup/` que estende.
Cadeia: `setup/docker` → `setup/registry`; `setup/ssh` para deploy e rollback; `setup/targets` gera a matriz.

Alvos de imagem ficam num único lugar: `ci/templates/images.yml` no GitLab e `.github/image-targets.json` no
GitHub. Laravel troca esse arquivo pelo de [assets/laravel/](assets/laravel/), com `prod` e `prod-web`.

## Estágios e gatilhos

| Estágio | Job | PR/MR e `main` | Tag `vX.Y.Z` | Bloqueia em |
| --- | --- | --- | --- | --- |
| lint | `lint-*` | sim | sim | hadolint, shellcheck, `compose config`, actionlint |
| test | `test-suite` | sim | sim | exit code do serviço `test` |
| build | `build-image` | sim, sem push | sim, sem push | falha de build de qualquer alvo `prod*` |
| scan | `scan-image`, `scan-repository` | sim | sim | CRITICAL ou HIGH corrigível, segredo, misconfig |
| publish | `publish-image`, `sign-image` | não | sim | push, SBOM, proveniência, assinatura |
| deploy | `verify-signature`, `deploy-production` | não | sim | assinatura e health gate na VPS |
| smoke | `smoke-production` | não | sim | `/healthz` pelo domínio público |
| rollback | `rollback-production` | não | só se smoke falhar | volta à release anterior |

Tag de release só é aceita no formato `v` mais SemVer sem sufixo; tag protegida no provedor.
Deploy roda um por vez: `concurrency` no GitHub e `resource_group: production` no GitLab.
Tag nova enquanto um deploy roda espera; não cancela deploy em andamento.

## Tags de imagem

- Publicadas: `X.Y.Z`, `X.Y` e `sha-<commit curto>`. `latest` não é publicada.
- Deploy usa `registry/projeto@sha256:<digest>` retornado pelo push, nunca a tag.
- Laravel publica `projeto` (FPM) e `projeto/web` (Nginx) com as mesmas tags; o deploy recebe os dois digests.

## Cache e build

- BuildKit via `docker buildx`; cache em `type=gha` no GitHub e `type=registry` em `<imagem>/cache` no GitLab.
- `test-suite` e `build-image` reaproveitam o cache dos estágios `deps` e `build`.
- `build-image` exporta o tar da imagem como artefato de um dia; `scan-image` escaneia esse tar, sem registry.
- `publish-image` reconstrói a partir do mesmo cache com SBOM e proveniência e grava o digest em `release-*.env`.
- Build multiplataforma só quando a VPS exige; padrão é `linux/amd64`, ou `linux/arm64` em VPS ARM.
- Labels OCI e `APP_VERSION`/`APP_REVISION` vêm das variáveis do provedor, nunca digitados à mão.

## Credenciais

| Secret ou variável | Uso | Escopo |
| --- | --- | --- |
| token do provedor | push no registry | `GITHUB_TOKEN` com `packages: write` ou `CI_JOB_TOKEN` |
| `REGISTRY_PULL_TOKEN` | pull na VPS | token só leitura de registry; GitLab deploy token `read_registry` |
| `DEPLOY_HOST`, `DEPLOY_USER` | SSH | ambiente `production` |
| `DEPLOY_SSH_KEY`, `DEPLOY_KNOWN_HOSTS` | SSH sem `StrictHostKeyChecking=no` | ambiente `production`, protegido |
| `PROD_ENV_FILE` | conteúdo do `.env` de produção | ambiente `production`, tipo file no GitLab, mascarado |

Secret de produção só existe no ambiente `production`, disponível apenas para tag protegida.
Job de PR de fork não recebe secret; `pull_request_target` é proibido.

## GitHub Actions

- `permissions` mínimo no topo (`contents: read`) e ampliado por job: `packages: write`, `id-token: write`.
- Toda action de terceiro fixada por SHA completo com a versão em comentário de fim de linha, gerenciado pelo Renovate.
- Ferramentas (hadolint, shellcheck, actionlint, Trivy) rodam por imagem com tag fixa, igual ao GitLab.
- Esse comentário de versão é a única exceção à regra de comentários, por ser metadado lido pelo bot.
- `environment: production` no job de deploy; regras de proteção e revisores ficam nas settings do repositório.
- `actions/checkout` com `persist-credentials: false`.
- Uso de expressão `${{ }}` dentro de `run` só com valor controlado; entrada de evento vai por `env:`.

## GitLab CI

- Jobs usam `docker:29-cli` com serviço `docker:29-dind` e TLS (`DOCKER_TLS_CERTDIR: /certs`).
- Runner precisa de modo privilegiado para dind; runner compartilhado do gitlab.com já atende.
- `workflow: rules` define pipelines de MR, `main` e tag; evita pipeline duplicado de branch e MR.
- `rules:` com `$CI_COMMIT_TAG =~ /^v\d+\.\d+\.\d+$/` para publish e deploy.
- `environment: name: production` com ambiente protegido; `resource_group: production` no deploy.
- Assinatura keyless usa `id_tokens` com `aud: sigstore`; GitLab self-managed sem Sigstore usa chave do cosign.
- `include: local` com glob por pasta de estágio; job nunca é declarado em `.gitlab-ci.yml`.
- Imagens de ferramenta com `entrypoint: [""]`, para o runner executar o `script` no shell da imagem.
