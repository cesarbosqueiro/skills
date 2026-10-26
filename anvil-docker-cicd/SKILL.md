---
name: anvil-docker-cicd
description: >-
  Docker para dev e prod com CI/CD em GitHub Actions ou GitLab CI e deploy em VPS por Compose; use ao containerizar,
  criar pipeline ou revisar entrega.
---

# Docker, CI/CD e deploy padronizados

Escopo: imagem, ambiente de desenvolvimento, pipeline e deploy de produção de projetos Node/TypeScript, Laravel,
Go e frontend estático. Todo projeto segue o mesmo layout, os mesmos estágios de imagem e o mesmo pipeline.
Produção é uma VPS com Docker Compose atrás de Traefik; a imagem vem do registry do próprio provedor Git.
Não pressupor Kubernetes, Swarm, staging, PaaS nem build na VPS.

## Leitura por demanda

- [quality.md](quality.md): contrato, versões, ferramentas, critério de entrega e forma da resposta.
- [triage.md](triage.md): varredura do que existe, perguntas pela caixa de diálogo e plano.
- [layout.md](layout.md): árvore de arquivos padrão, nomes, estágios e variáveis comuns a todo projeto.
- [images.md](images.md): regras de Dockerfile, base, usuário, cache, segredo de build e healthcheck.
- [stacks.md](stacks.md): particularidades de Node, Laravel com PHP-FPM e Nginx, Go e frontend estático.
- [compose.md](compose.md): Compose de desenvolvimento e de produção, rede, volume, limite e log.
- [pipeline.md](pipeline.md): estágios do CI, tags de imagem, GitHub Actions e GitLab CI.
- [supply-chain.md](supply-chain.md): hadolint, Trivy, SBOM, cosign, pin por digest e SHA.
- [deploy.md](deploy.md): VPS, Traefik, `.env` a partir de secrets, migração, health gate e rollback.
- [verification.md](verification.md): como provar que imagem, Compose, pipeline e deploy funcionam.
- [assets/](assets/): Dockerfiles por stack, Compose, pipelines por estágio, deploy, Traefik e templates.

Ler `quality.md` e `layout.md` antes de produzir ou revisar qualquer arquivo de container ou pipeline.

## Fluxo antes de escrever

1. Varrer o repositório conforme [triage.md](triage.md): stack, Dockerfile, Compose e pipeline existentes.
2. Fechar requisitos abertos pela caixa de diálogo (`AskUserQuestion` no Claude Code), em rodadas.
3. Registrar desvios do padrão em ADR com [assets/adr-template.md](assets/adr-template.md); obter aprovação.
4. Copiar os assets da stack, ajustar nomes e portas, e validar conforme [verification.md](verification.md).

## Regras do padrão

- Um `Dockerfile` na raiz com estágios `base`, `deps`, `dev`, `build`, `test` e `prod`; nenhum Dockerfile por ambiente.
- Desenvolvimento roda com `docker compose up` usando o alvo `dev`; produção roda a imagem do alvo `prod`.
- Imagem de produção não contém compilador, dependência de dev, código de teste, `.git`, `.env` nem segredo.
- Container de produção roda como usuário não root, com filesystem somente leitura quando a stack permite.
- Toda imagem base tem versão explícita e digest fixado por bot de atualização; `latest` é proibido.
- Testes rodam dentro do alvo `test`, na mesma versão de runtime da imagem de produção.
- Compose sempre em `docker-compose.yml` (dev) e `deploy/docker-compose.prod.yml` (produção).
- Pipeline tem uma pasta por estágio e um arquivo por etapa, herdando de templates; nada é copiado entre jobs.
- Pipeline bloqueia em hadolint, testes, build e Trivy com CRITICAL ou HIGH corrigível; publica SBOM e assinatura.
- Imagem só é publicada por tag `vX.Y.Z`; o deploy de produção usa o digest da imagem publicada naquela tag.
- Ação de terceiros no GitHub é fixada por SHA completo; imagem de job no GitLab é fixada por versão e digest.
- Segredo vem dos secrets do provedor, chega à VPS como `.env` com permissão 600 e nunca entra no repositório.
- Deploy só termina com sucesso depois do healthcheck; falha volta à release anterior registrada na VPS.
- Migração roda uma vez por release, antes de trocar os containers, e precisa ser compatível com a versão anterior.
