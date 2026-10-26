# Cadeia de suprimentos

## Fixação de versões

- Imagem base: tag com versão e digest (`node:24-trixie-slim@sha256:...`); Renovate atualiza os dois.
- Action do GitHub: SHA completo de 40 caracteres; tag mutável é proibida, inclusive de mantenedor oficial.
- Imagem de job do GitLab e de ferramenta (hadolint, Trivy, cosign): versão explícita, digest quando o bot gerencia.
- Ferramenta baixada por script (`curl | sh`) é proibida; usar imagem oficial ou action fixada.
- Atualização de base e action entra por MR do Renovate, passa pelo pipeline completo e é revisada.

O incidente de 2026-03 no `aquasecurity/trivy-action` reescreveu 76 tags com malware que roubava credenciais.
Só referências por SHA anterior ao ataque ficaram seguras. Esse é o motivo da regra, não preferência de estilo.

## Lint

- hadolint com [assets/.hadolint.yaml](assets/.hadolint.yaml): `failure-threshold: warning`, registries confiáveis.
- Supressão por `# hadolint ignore` é proibida; regra inadequada ao padrão sai do `.hadolint.yaml` com ADR.
- DL3008 e DL3018 (versão em `apt-get`/`apk add`) ficam desligadas: o digest da base já fixa o conjunto, e versão
  de pacote fixada quebra o build quando a distribuição publica correção.
- Imagem Alpine de terceiro em `prod` (Nginx) roda `apk upgrade --no-cache`, para não esperar o rebuild upstream.
- shellcheck em `deploy/*.sh` e em todo script chamado pelo Dockerfile.
- `docker compose config --quiet` nos dois arquivos, com `.env.example` como fonte de variáveis no CI.
- actionlint no GitHub; no GitLab, validação pelo editor de pipeline ou `glab ci lint`.

## Scan

- `trivy image` na imagem `prod` antes do push: `--severity CRITICAL,HIGH --ignore-unfixed --exit-code 1`.
- `trivy fs --scanners secret,misconfig` no repositório: segredo em código e misconfig de Dockerfile e Compose.
- Exceção de CVE só em `.trivyignore` com ID, motivo, responsável e data de expiração, registrada em ADR.
- Banco de vulnerabilidades com cache do provedor; falha de download do banco falha o job, não pula o scan.
- Scan agendado semanal da imagem em produção, porque CVE nova aparece depois do deploy.

## SBOM, proveniência e assinatura

- Build de publicação com `--sbom=true` e `--provenance=mode=max`; atestados ficam no registry junto da imagem.
- Assinatura com cosign v3, keyless por OIDC do provedor, sempre sobre o digest, nunca sobre a tag.
- GitHub: `id-token: write` e `sigstore/cosign-installer` v4 fixado por SHA.
- GitLab.com: `id_tokens.SIGSTORE_ID_TOKEN.aud: sigstore`. Self-managed sem Sigstore: chave do cosign em variável.
- Verificação antes do deploy: `cosign verify` com identidade do workflow ou do projeto e emissor OIDC.
- Imagem sem assinatura válida não é implantada; o deploy falha antes de qualquer `pull` na VPS.

## Identidade esperada na verificação

GitHub, com `--certificate-identity-regexp` e emissor `https://token.actions.githubusercontent.com`:

```text
^https://github.com/<owner>/<repo>/.github/workflows/ci.yml@refs/tags/v
```

GitLab.com, com `--certificate-identity` exata da tag e emissor `https://gitlab.com`:

```text
https://gitlab.com/<grupo>/<projeto>//.gitlab-ci.yml@refs/tags/vX.Y.Z
```
