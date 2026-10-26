# Stacks

Cada stack tem um Dockerfile em [assets/](assets/). Copiar para a raiz como `Dockerfile` e ajustar só o que muda.
Pasta `docker/` do asset vai para a raiz do projeto com a mesma estrutura.
Banco padrão dos assets é PostgreSQL 18 e Redis 8; MySQL ou MariaDB entram por ADR.

| Stack | Scripts ou ferramentas que o alvo `test` espera |
| --- | --- |
| Node e frontend | `npm run lint`, `npm run typecheck`, `npm test`, `npm run build` |
| Laravel | `vendor/bin/pint`, `vendor/bin/phpstan`, `php artisan test` |
| Go | `go vet`, `go test -race`; `cmd/server` com subcomandos `healthcheck` e `migrate` |

## Node e TypeScript

Asset: [assets/node/Dockerfile](assets/node/Dockerfile).

- Versão vem de `engines.node`; package manager vem de `packageManager` e é ativado por Corepack.
- `deps` instala só produção (`npm ci --omit=dev`); `build` instala tudo e gera `dist/`.
- `dev` roda `tsx watch` ou o script `dev` do projeto, com código por bind mount e `node_modules` em volume.
- `prod` executa `node dist/main.js`; nunca `tsx`, `ts-node` ou `npm start`, que não repassa sinal.
- `prod` remove `npm`, `npx` e Corepack da imagem base; o `npm` embutido traz CVEs próprias para o runtime.
- `NODE_ENV=production` em `prod`; `NODE_OPTIONS` com `--max-old-space-size` abaixo do limite de memória.
- Next.js usa `output: 'standalone'` e copia `.next/standalone`, `.next/static` e `public/` para `prod`.
- `read_only: true` com `tmpfs: /tmp`.

## Laravel com PHP-FPM e Nginx

Asset: [assets/laravel/](assets/laravel/): Dockerfile, `docker/nginx/`, `docker/php/`, Compose, `.env.example`
e os arquivos de alvos `image-targets.json` (GitHub) e `images.yml` (GitLab).

- Duas imagens do mesmo Dockerfile: alvo `prod` (PHP-FPM) e alvo `prod-web` (Nginx com `public/` compilado).
- `prod-web` vem antes de `prod` no arquivo, para que `prod` continue o último estágio.
- Serviços de produção: `web` (Nginx, 8080), `app` (FPM, 9000 só na rede `internal`), `queue` e `scheduler`.
- `queue` e `scheduler` usam a imagem `app` com outro `command`: `queue:work` e `schedule:work`.
- Extensões entram por `install-php-extensions` com versão fixada; nada de `pecl install` solto.
- `composer install --no-dev --classmap-authoritative` em `deps`; assets do Vite compilados num estágio Node.
- `php.ini` de produção com OPcache sem `validate_timestamps`; `dev` usa o ini de desenvolvimento e Xdebug.
- Entrypoint de `app` roda `php artisan optimize` e termina com `exec`; não roda `migrate`.
- `STOPSIGNAL SIGQUIT` no FPM; `queue:work` recebe SIGTERM e termina o job atual dentro do `stop_grace_period`.
- Rota de saúde: `health: '/healthz'` em `bootstrap/app.php`, servida pelo Nginx até o FPM.
- Nginx resolve `app` pelo DNS do Docker (`resolver 127.0.0.11`) a cada requisição; `upstream` fixo guarda o IP
  antigo e deixa o `web` unhealthy quando o `app` é recriado no deploy ou no rollback.
- Gravável: `storage/` em volume `storage-data`; `bootstrap/cache` em `tmpfs`; demais caminhos `read_only`.
- Sessão, cache e fila em Redis ou banco; nada em arquivo local quando há mais de um container lendo.

## Go

Asset: [assets/go/Dockerfile](assets/go/Dockerfile).

- Versão vem da diretiva `go` e de `toolchain` no `go.mod`; `GOTOOLCHAIN=local` no build.
- Build com `CGO_ENABLED=0`, `-trimpath` e `-ldflags "-s -w -X main.version=..."`.
- `prod` é `gcr.io/distroless/static-debian13:nonroot` com só o binário; sem shell.
- O binário oferece subcomando `healthcheck`, usado pelo Compose, porque a imagem não tem `wget`.
- `dev` usa `air` com versão fixada para recompilar em mudança de arquivo.
- CGO obrigatório troca a base para `distroless/base-debian13:nonroot` e exige ADR.
- `read_only: true` sem exceção, salvo diretório de dados declarado.
- Compose troca o healthcheck por `["CMD", "/app/server", "healthcheck"]` e o volume `node-modules` por cache
  de módulos em `/go/pkg/mod`; `migrate` usa `["/app/server", "migrate"]`.

## Frontend estático

Asset: [assets/frontend/](assets/frontend/): Dockerfile e `docker/nginx/spa.conf`.

- Vite, React, Vue ou Svelte com saída estática; Next.js com SSR segue a seção Node.
- Variável `VITE_*` é pública e gravada no build; entra por `ARG` no estágio `build`, nunca segredo.
- `prod` é `nginxinc/nginx-unprivileged` servindo `dist/` em 8080, com fallback para `index.html`.
- Arquivo com hash no nome recebe cache longo e `immutable`; `index.html` recebe `no-cache`.
- Cabeçalhos de segurança no Nginx: CSP definida pelo projeto, `X-Content-Type-Options`, `Referrer-Policy`.
- `/healthz` retorna 200 direto do Nginx.
- `read_only: true` com `tmpfs` em `/tmp` e `/var/cache/nginx`.
- Compose remove `db`, `redis` e `migrate` e usa healthcheck por `wget`.
- `dev` roda o dev server do Vite com `--host 0.0.0.0` e HMR na porta publicada.
