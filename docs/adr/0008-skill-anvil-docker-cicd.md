# ADR 0008: Docker, CI/CD e deploy padronizados com anvil-docker-cicd

- Estado: aceito pelo usuário nas rodadas de perguntas desta sessão.
- Data: 2026-10-26.
- Responsável pela implementação documental: agente nesta sessão.
- Evidência: pedido de skill Docker dev/prod e CI/CD em GitHub e GitLab no conceito anvil, com o mesmo padrão
  para todos os projetos; respostas às duas rodadas de perguntas e ajuste posterior de nomes e estrutura do CI.
- Escopo da decisão: organização e conteúdo deste pacote; não altera projetos existentes.

## Contexto

Cada projeto montava Dockerfile, Compose e pipeline do seu jeito, sem estágios, nomes ou gatilhos comuns.
O catálogo já tem skills por linguagem, mas nenhuma cobre imagem, ambiente de desenvolvimento, pipeline e deploy.
Em 2026-03 a action `aquasecurity/trivy-action` teve 76 tags reescritas com malware (CVE-2026-33634), o que
tornou a fixação por SHA e o uso mínimo de actions de terceiros um requisito, não preferência.

## Alternativas

Uma skill por provedor duplicaria as regras de imagem e deploy e permitiria divergência entre projetos.
Pipeline em arquivo único é mais simples de ler no início, mas mistura etapas e incentiva copiar passos.
Kubernetes ou Swarm dariam rolling update nativo, mas o usuário opera VPS com Compose.
Staging foi descartado pelo usuário; produção é promovida apenas por tag.

## Decisão

Criar `anvil-docker-cicd` no formato das demais: `SKILL.md` curto, `quality.md` com o contrato comum, documentos
por área e assets copiáveis.
Respostas do usuário: stacks Node/TypeScript, Laravel, Go e frontend estático; deploy por Compose em VPS;
registry do próprio provedor (GHCR e GitLab Container Registry); hadolint, Trivy, testes no container, SBOM e
assinatura obrigatórios; só produção, por tag `vX.Y.Z`; Traefik; Laravel com PHP-FPM e Nginx; segredos do CI
gravados como `.env` na VPS.
Ajuste posterior do usuário: arquivos Compose começam com `docker-compose`; pipeline dividido em uma pasta por
estágio, um arquivo por etapa, com herança de templates.
No GitLab a herança usa `extends` e `!reference`; no GitHub, que só lê workflows na raiz de `.github/workflows/`,
a divisão usa composite actions em `.github/actions/<estágio>/<etapa>/`.
Ferramentas de lint e scan rodam por imagem com tag fixa nos dois provedores; só actions oficiais da Docker,
GitHub e Sigstore são usadas, fixadas por SHA resolvido com `git ls-remote` em 2026-10-26.

## Consequências

Todo projeto tem os mesmos comandos: `docker compose up`, `docker compose --profile test run --rm test` e tag
para publicar. Desvio do layout exige ADR no projeto.
Rollback não desfaz migração; toda migração passa a ser expand e contract.
A tabela de versões em `quality.md` envelhece e precisa ser revisada a cada uso; Node 26 entra em LTS ativo em
2026-10-28 e o asset Node deve subir depois disso.
O publish reconstrói a partir do cache em vez de promover o tar escaneado, para gerar SBOM e proveniência pelo
BuildKit; a imagem publicada vem do mesmo commit e do mesmo cache, mas não é o mesmo artefato byte a byte.

## Verificação e revisão

Executado com Docker 29.8.0 e Compose v5 em 2026-10-26:

- hadolint 2.15.1 nos quatro Dockerfiles e shellcheck 0.11.0 em `deploy.sh` e no entrypoint: sem achados.
- Fixtures mínimas de Node, Go e frontend e um Laravel recém-criado: alvos `dev`, `test`, `prod` e `prod-web`
  construídos; imagens `prod` com usuário numérico, `--read-only`, `cap_drop ALL`, healthcheck verde e exit 0 no
  `docker stop`.
- Trivy 0.76.1 pelo tar da imagem, como no pipeline: Go limpo de início; Node e frontend limpos após correção.
- Laravel com `docker-compose.prod.yml`: migração, seis serviços e `/healthz` por Nginx, FPM e Laravel.
- `deploy.sh` contra registry local: deploy bom, deploy com healthcheck quebrado e rollback automático, rollback
  manual, bloqueio de deploy simultâneo e `.env` com permissão 600.
- `docker compose config` nos cinco Compose, actionlint 1.7.12 no workflow e parse YAML do GitLab.

Defeitos achados e corrigidos na execução: `COPY` de `node_modules` inexistente; `npm` da base com CVEs em `prod`;
`curl` do Alpine com CVE no Nginx; `go test -race` sem CGO; Nginx guardando o IP antigo do `app` após rollback.
Não executado: pipeline real em GitHub ou GitLab, cosign, Traefik com Let's Encrypt e Compose de dev do Laravel.

## Evidências consultadas

- Releases de Docker Compose, Node.js, PHP 8.5, Go 1.27, Traefik 3.7, Trivy, cosign v3 e actions da Docker,
  consultadas em 2026-10-26.
- Advisory GHSA-69fq-xp46-6x23 sobre o comprometimento do `trivy-action`.
- Documentação do GitLab sobre assinatura keyless com Sigstore.
- Pacotes `anvil-minecraft-plugins` e `anvil-node-typescript` deste repositório, como referência de estrutura.
