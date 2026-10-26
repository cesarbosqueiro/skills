# Deploy em VPS

Produção é uma VPS com Docker Engine e Compose, Traefik na frente e um diretório por projeto.
O pipeline nunca constrói na VPS: ele envia arquivos, grava `.env` e chama `deploy/deploy.sh`.

## Preparação da VPS, uma vez

1. Instalar Docker Engine e o plugin Compose pelo repositório oficial da Docker; nunca pelo pacote da distribuição.
2. Criar o usuário `deploy`, só com chave SSH, no grupo `docker`; login por senha e root por SSH desligados.
3. Liberar só 22, 80 e 443 no firewall; porta de banco, Redis ou app nunca fica pública.
4. Criar a rede `docker network create proxy` e subir o Traefik de [assets/traefik/](assets/traefik/).
5. Criar `/opt/apps/<projeto>` com dono `deploy` e permissão 750.
6. Registrar a chave de host em `DEPLOY_KNOWN_HOSTS` com `ssh-keyscan` conferido contra o fingerprint da VPS.

Grupo `docker` equivale a root na VPS. A chave de deploy é exclusiva do pipeline e rotacionada com o servidor.

## Traefik

- Um Traefik por VPS, compartilhado pelos projetos, em `/opt/traefik` com versão fixada.
- Entrypoints `web` (80, só redireciona para HTTPS) e `websecure` (443).
- Let's Encrypt por HTTP-01, ou DNS-01 quando há wildcard; `acme.json` com permissão 600 em volume.
- Provider Docker com `exposedByDefault: false` e `network: proxy`.
- Socket do Docker montado só no Traefik, somente leitura; nenhum app recebe o socket.
- Middleware `secure-headers` (HSTS, nosniff, referrer) em arquivo dinâmico, usado por todos os routers.
- Dashboard desligado em produção, ou atrás de autenticação e IP permitido.

## Arquivos na VPS

```text
/opt/apps/<projeto>/
├── docker-compose.prod.yml     copiado de deploy/ a cada deploy
├── deploy.sh             copiado de deploy/ a cada deploy
├── .env                  runtime, 600, escrito a partir de PROD_ENV_FILE
├── release.env           IMAGE_REF e WEB_IMAGE_REF da release atual, escrito pelo script
├── release.previous.env  release anterior, alvo do rollback
└── releases.log          uma linha por deploy: instante, versão, digest, resultado
```

## Sequência do deploy

O job `deploy-production` executa em ordem:

1. Verificar a assinatura do digest com `cosign verify`; falha encerra antes de tocar a VPS.
2. Copiar `docker-compose.prod.yml`, `deploy.sh` e `.env.next` com `scp`; `.env.next` criado com `umask 077`.
3. Fazer `docker login` na VPS com `REGISTRY_PULL_TOKEN` por `--password-stdin`.
4. Chamar `deploy.sh deploy <versão> <image-ref> [web-image-ref]`.
5. Conferir `https://<domínio>/healthz` de fora da VPS, com retry curto; falha chama `deploy.sh rollback`.

O script [assets/deploy.sh](assets/deploy.sh) faz na VPS:

1. Pegar um `flock` do diretório; segundo deploy simultâneo falha em vez de esperar.
2. Guardar `release.env` e `.env` atuais como anteriores; instalar o novo `.env` e o novo `release.env`.
3. `docker compose pull` dos serviços da release.
4. Rodar o serviço `migrate` (profile `migrate`) com `run --rm`, quando ele existe no Compose.
5. `docker compose up -d --wait --wait-timeout <prazo> --remove-orphans`.
6. Falha em 3, 5 ou no health: restaurar os arquivos anteriores, subir de novo com `--wait` e sair com erro.
7. Sucesso: registrar em `releases.log` e remover imagens sem uso com mais de sete dias.

## Migração

- Migração roda como serviço `migrate` de [docker-compose.prod.yml](assets/docker-compose.prod.yml), com a imagem nova.
- Comando por stack: `php artisan migrate --force`, `node dist/migrate.js`, binário com subcomando `migrate`.
- Rollback de deploy não desfaz migração. Por isso toda migração é aditiva e compatível com a release anterior.
- Remoção de coluna, renome e mudança de tipo acontecem em duas releases: expandir, migrar uso, contrair.
- Migração demorada ou com lock de tabela grande é planejada fora do deploy e registrada em ADR.

## Rollback

- Automático: o script volta para `release.previous.env` quando o deploy falha.
- Manual: `ssh deploy@vps /opt/apps/<projeto>/deploy.sh rollback`, ou re-executar o job da tag anterior.
- Re-executar a tag anterior reaproveita o digest assinado; nenhuma imagem é reconstruída para rollback.

## Dados

- Banco na VPS usa volume nomeado com backup diário fora da VPS e teste de restauração mensal.
- Banco gerenciado fora da VPS é preferível para produção com dado de cliente; decisão registrada em ADR.
- `docker compose down -v` em produção é proibido; volume removido é dado perdido.
