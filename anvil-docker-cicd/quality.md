# Qualidade

## Contrato de engenharia

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos. Conflito é defeito a corrigir.
Preservar requisitos existentes; justificar decisões na descrição da mudança ou em ADR, não no arquivo.

- Máximo de 120 caracteres por linha em Dockerfile, Compose, pipeline, shell e config de proxy.
- Arquivo autoral até 300 linhas físicas; função de shell até 40 linhas, com até quatro parâmetros posicionais.
- Pipeline com mais de 300 linhas é dividido por `include` (GitLab) ou workflow reutilizável (GitHub).
- Nomes de serviço, estágio, job, volume, rede e variável expressam papel: `app`, `queue`, `build-image`, `db-data`.
- Proibir nomes vagos como `main-service`, `stuff`, `temp`, `test2`, `new-ci` e abreviações próprias.
- Nenhum comentário explicativo, código comentado ou marcador de tarefa em Dockerfile, Compose, pipeline e script.
- `.env.example` é interface do operador: cada variável tem comentário com finalidade, formato e se é segredo.
- Proibir `# hadolint ignore`, `|| true` para esconder falha, `allow_failure: true` e `continue-on-error: true`.
- Script de deploy usa `#!/usr/bin/env bash` com `set -Eeuo pipefail`; entrypoint em Alpine usa `/bin/sh` POSIX.
- Todo script tem variáveis entre aspas e passa em shellcheck sem exceção.
- Não escrever arquivo incompleto. Fragmento documental declara escopo; asset copiado precisa executar.
- Lockfiles, arquivos gerados e configuração de terceiros não são código autoral sujeito a tamanho.

## Decisão antes da implementação

0. Executar a triagem de triage.md e registrar cada desvio do padrão em ADR.
1. Identificar processos do projeto: HTTP, worker, scheduler, migração, assets estáticos e CLI.
2. Classificar cada configuração: build-time público, runtime não secreto, runtime secreto.
3. Começar pelo asset da stack sem alteração; mudar só o que o projeto exige e justificar.
4. Serviço novo no Compose exige processo real; não adicionar banco, cache ou fila sem consumidor no código.
5. Ferramenta nova no pipeline exige um controle que as existentes não cobrem.

## Contratos operacionais

- Processo principal é PID 1 em forma exec, ou roda sob `init: true`; ele recebe SIGTERM e encerra em ordem.
- `stop_grace_period` cobre o prazo de drenagem do processo; prazo menor que a drenagem perde trabalho.
- Healthcheck testa a capacidade de atender, não só que a porta abriu; dependência entra por `service_healthy`.
- Log sai em stdout e stderr, estruturado, sem segredo e com rotação definida no driver.
- Todo volume tem dono, finalidade e política de backup; dado de produção nunca mora em bind mount anônimo.
- Recursos têm limite de memória e CPU em produção; sem limite, um container derruba a VPS.
- Mudança de schema é expand e contract: a release N roda com o schema de N-1 e de N.
- Retry de deploy só para falha transitória de rede ou registry, com limite e espera crescente.

## Critério de entrega

Executar hadolint, shellcheck, `docker compose config` dos dois Compose, actionlint ou `glab ci lint`.
Construir os alvos `dev`, `test` e `prod`; rodar o alvo `test`; subir o Compose de dev e checar o healthcheck.
Rodar Trivy na imagem `prod` e verificar que ela roda como não root e sem ferramenta de build.
Deploy é aprovado só com healthcheck verde na VPS e rollback exercitado ao menos uma vez por projeto.
Ferramenta ausente, etapa não executada ou daemon indisponível é resultado não verificado, nunca aprovação.

## Forma da resposta

O leitor tem pouco tempo e memória de trabalho curta. Respostas, relatórios e descrições de mudança seguem estas regras:

- Primeira linha: o que mudou ou a conclusão. Segunda: a próxima ação concreta, executável em poucos minutos.
- Português do Brasil, frases curtas, uma ideia por item; nenhuma frase de abertura, recapitulação ou fechamento.
- Trabalho com mais de um passo vira lista numerada; cada passo é uma ação limitada, sem "e depois" encadeado.
- Retomar o estado em toda resposta: etapa atual de N, o que terminou e o que vem a seguir.
- Mostrar o que passou a funcionar com algo verificável: comando, URL de health, job do pipeline ou `arquivo:linha`.
- Listas de até cinco itens; mais itens são agrupados, com os mais relevantes primeiro.
- Estimativa de esforço em unidade concreta (minutos, horas, dias), nunca "um pouco de trabalho".
- Erro descrito por causa, local e correção, sem adjetivo. Status visível: ✅ feito, ❌ falhou, ⬜ falta fazer.
- Assunto paralelo encontrado no caminho fica para o fim, como pergunta separada.

## Versões e ferramentas

Reconsultar releases estáveis na execução da tarefa; os números abaixo registram a consulta de 2026-10-26.
Tag de versão nos assets é ponto de partida; o bot de atualização fixa o digest e propõe as subidas.

| Item | Linha consultada | Observação |
| --- | --- | --- |
| Docker Engine | 29.x | Engine 29.6.1 com correções de segurança em 2026-07 |
| Docker Compose | v5.x | v5.6.0 em 2026-10-02; arquivo `docker-compose.yml` sem campo `version` |
| Node.js | 24 LTS | 26 entra em LTS ativo em 2026-10-28; subir o asset depois dessa data |
| PHP | 8.5 | 8.5.8 era o patch mais novo observado; imagem oficial `php:8.5-fpm-alpine` |
| Go | 1.27 | 1.27.0 em 2026-08-19; runtime em distroless `static-debian13:nonroot` |
| Nginx | 1.30 estável | imagem `nginxinc/nginx-unprivileged`, porta 8080 |
| Traefik | v3.7 | patch 3.7.x mais novo; checar regressões de ACME por DNS |
| Trivy | 0.76.x | action comprometida em 2026-03 (CVE-2026-33634): usar só por SHA verificado |
| cosign | v3 | bundle obrigatório; no GitHub exige `cosign-installer` v4 |
| docker/build-push-action | v7 | `metadata-action` v6, `setup-buildx-action` e `login-action` atuais |

Não adotar beta, release candidate, release ímpar de Node nem imagem sem mantenedor oficial como base.

## Fontes

- [Docker Compose releases](https://github.com/docker/compose/releases) e [Moby](https://github.com/moby/moby/releases).
- [Node.js releases](https://nodejs.org/en/about/previous-releases).
- [PHP releases](https://www.php.net/releases/) e [imagem oficial](https://hub.docker.com/_/php).
- [Go 1.27](https://go.dev/doc/go1.27) e [distroless](https://github.com/GoogleContainerTools/distroless).
- [Traefik releases](https://github.com/traefik/traefik/releases).
- [CVE-2026-33634](https://osv.dev/vulnerability/GHSA-69fq-xp46-6x23) e [Trivy](https://trivy.dev/).
- [Assinatura keyless no GitLab](https://docs.gitlab.com/ci/yaml/signing_examples/).
