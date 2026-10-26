# Compose

Dois arquivos com papéis separados. Nenhum override implícito entre eles.
Todo arquivo Compose começa com `docker-compose`; `compose.yaml` e `compose.override.yml` não são usados.

| Arquivo | Ambiente | Imagem | Dados |
| --- | --- | --- | --- |
| `docker-compose.yml` | dev local e testes de integração | `build:` com alvo `dev` ou `test` | volumes descartáveis |
| `deploy/docker-compose.prod.yml` | VPS | `image: ${IMAGE_REF}` com digest | volumes nomeados com backup |

Sem campo `version`; o Compose atual ignora e avisa. Nome do projeto em `name:` no topo.

## Desenvolvimento: `docker-compose.yml`

Asset: [assets/docker-compose.yml](assets/docker-compose.yml).

- `app` constrói `target: dev`, monta o código por bind mount e mantém dependências em volume nomeado.
- `develop.watch` com `sync` para código e `rebuild` para manifesto e lockfile, quando a stack não tem reload.
- Porta publicada só em `127.0.0.1`; dev nunca expõe banco ou Redis em `0.0.0.0`.
- `db` e `redis` com healthcheck; `app` depende com `condition: service_healthy`.
- Serviço `test` no `profile: test`: alvo `test`, `APP_ENV=test`, mesmo `db` e `redis`, sem bind mount.
- `env_file: .env` com `required: false` em dev; `.env` é copiado de `.env.example` e está no `.gitignore`.
- Mesma versão de banco e Redis que produção; divergência de versão é bug esperando acontecer.

## Produção: `deploy/docker-compose.prod.yml`

Asset: [assets/docker-compose.prod.yml](assets/docker-compose.prod.yml).

- Só `image:`; `build:` é proibido. Referência por digest em `IMAGE_REF`, gravada pelo pipeline.
- `restart: unless-stopped`, `init: true` quando o processo não trata sinal, `stop_grace_period` explícito.
- `read_only: true`, `tmpfs` para os caminhos graváveis, `cap_drop: [ALL]`, `security_opt: [no-new-privileges:true]`.
- `deploy.resources.limits` com memória e CPU por serviço; reservas quando a VPS hospeda vários projetos.
- `logging` com driver `json-file` (ou `local`), `max-size` e `max-file`; sem log infinito em disco.
- Healthcheck em todo serviço HTTP e banco, com `start_period` coerente com o boot real.
- Worker e scheduler sem endpoint não recebem healthcheck falso; dependem de `restart` e de alerta de fila.
- Nenhuma porta publicada pelo app; o Traefik alcança o serviço pela rede externa `proxy`.
- Banco e Redis, quando rodam na VPS, ficam só na rede `internal` e nunca em `proxy`.
- `env_file: .env` obrigatório; variável ausente quebra o `docker compose config` com `${VAR:?mensagem}`.

## Traefik por labels

Somente o serviço HTTP público recebe labels; o Traefik roda com `exposedByDefault=false`.
Labels em forma de lista, porque o Compose interpola valores e não chaves de mapa.

```yaml
labels:
  - traefik.enable=true
  - traefik.docker.network=proxy
  - traefik.http.routers.${APP_NAME}.rule=Host(`${APP_DOMAIN}`)
  - traefik.http.routers.${APP_NAME}.entrypoints=websecure
  - traefik.http.routers.${APP_NAME}.tls.certresolver=letsencrypt
  - traefik.http.routers.${APP_NAME}.middlewares=secure-headers@file
  - traefik.http.services.${APP_NAME}.loadbalancer.server.port=8080
```

Nome do router e do service vem de `APP_NAME`, igual ao `name:` do Compose e único na VPS.
Middleware comum (HSTS, compressão) mora no Traefik e é referenciado por `@file`; o projeto não redefine cabeçalhos.

## Proibido

- `network_mode: host`, `privileged: true`, montar `/var/run/docker.sock` em app.
- `container_name` fixo, que impede rodar duas instâncias e colide entre projetos.
- `depends_on` sem `condition` para serviço com healthcheck.
- `links`, `external_links` e rede padrão implícita em produção.
