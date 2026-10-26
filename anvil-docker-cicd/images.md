# Imagens

## Base e versões

- `FROM` usa tag com versão de runtime e variante (`node:24-trixie-slim`), fixada por digest pelo Renovate.
- Versão de runtime entra por `ARG` declarado no topo, antes do primeiro `FROM`, e bate com o manifesto do projeto.
- Preferir slim Debian ou Alpine oficial; distroless quando o artefato é binário estático.
- Alpine só quando a stack não depende de glibc; módulo nativo compilado para glibc quebra em musl.
- Primeira linha do arquivo é `# syntax=docker/dockerfile:1`, para usar a sintaxe estável atual do BuildKit.

## Camadas e cache

- Copiar manifesto e lockfile antes do código; instalar dependências; só então copiar o restante.
- Cache de gerenciador de pacotes usa `RUN --mount=type=cache`, nunca camada com cache de download.
- Instalação por lockfile: `npm ci`, `composer install --no-dev`, `go mod download`; nunca resolver versões no build.
- `apt-get` com `--no-install-recommends` e limpeza de lista no mesmo `RUN`; `apk add --no-cache`.
- `.dockerignore` nega por padrão quando possível e libera só o que o build lê.
- Estágios independentes não dependem entre si sem necessidade; BuildKit os executa em paralelo.

## Usuário e filesystem

- Criar usuário e grupo `app` com UID e GID 10001 em `base`; `prod` termina com `USER app` ou `USER 10001:10001`.
- Distroless usa a variante `:nonroot`; não reintroduzir root para corrigir permissão.
- Código e dependências pertencem a root e são legíveis por `app`; o processo não reescreve o próprio código.
- Diretório gravável é explícito (`/tmp`, cache, storage) e vira `tmpfs` ou volume no Compose de produção.
- Produção usa `read_only: true` quando a stack permite; exceções ficam listadas em [stacks.md](stacks.md).

## Processo

- `ENTRYPOINT` e `CMD` em forma exec (array JSON); shell wrapper só quando prepara algo e termina com `exec`.
- O processo trata SIGTERM; sem isso, Compose usa `init: true` para ter um init que repasse o sinal.
- `STOPSIGNAL` declarado quando o processo usa outro sinal para parada ordenada (PHP-FPM usa `SIGQUIT`).
- Entrypoint não roda migração; migração é etapa do deploy, conforme [deploy.md](deploy.md).
- `EXPOSE 8080` documenta a porta; publicação de porta é decisão do Compose.

## Segredos e metadados

- Token de registry privado, chave SSH ou credencial de pacote no build usam `RUN --mount=type=secret`.
- Nenhum `ARG` com nome de segredo; hadolint e o Trivy de secret scanning rejeitam o build.
- Labels OCI vêm do pipeline (`org.opencontainers.image.source`, `revision`, `version`, `created`).
- Versão e commit da aplicação entram por `ARG APP_VERSION` e `ARG APP_REVISION` no estágio `prod`.

## Healthcheck

O healthcheck mora no Compose, não no Dockerfile, para que dev, teste e produção ajustem intervalos.
A imagem precisa oferecer um comando de checagem sem instalar ferramenta extra:

| Stack | Comando de checagem |
| --- | --- |
| Node | `node -e` com `fetch` em `http://127.0.0.1:8080/healthz` e `AbortSignal.timeout` |
| Go | o próprio binário com subcomando `healthcheck` |
| PHP-FPM | `cgi-fcgi` do pacote `fcgi` contra `ping.path` do pool, esperando `pong` |
| Nginx | `wget -q --spider http://127.0.0.1:8080/healthz` (BusyBox da imagem Alpine) |

## O que a imagem de produção nunca contém

- Compilador, `git`, `curl` instalado só para debug, gerenciador de pacotes de dev, Xdebug, ferramenta de teste.
- `.git`, `.env`, `tests/`, `node_modules` de dev, fontes TypeScript quando o runtime executa `dist/`.
- Chave privada, token, certificado de cliente ou dump de banco.
