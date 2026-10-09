---
name: anvil-owasp-web-review
description: >-
  Revisar segurança de aplicações web e APIs com evidências, ASVS, OWASP Top 10, controles de API e ADRs.
---

# Revisão OWASP de web e APIs


Use para revisão de código, arquitetura, configuração ou mudanças de segurança em aplicação web/API autorizada.
Pacote independente; não depende de skills de linguagem ou de mobile.

## Fluxo

1. Ler [quality.md](quality.md), [review.md](review.md), escopo e ADRs disponíveis.
2. Fixar revisão do alvo, standards e ameaças relevantes; inventariar entradas e fronteiras de confiança.
3. Percorrer [controls.md](controls.md) e rastrear dados/autorização até o efeito real.
4. Executar verificações locais pertinentes; testes dinâmicos só nos ambientes e operações do escopo autorizado.
5. Triar evidência, confirmar pré-condições e separar vulnerabilidades de problemas de engenharia.
6. Entregar [assets/security-report.md](assets/security-report.md), cobertura e ADRs de decisões pertinentes.

ASVS define requisitos verificáveis; Top 10 orienta riscos e não substitui matriz de controles.
Fixar a release de ASVS e verificar identificadores na fonte antes de citá-los; não inventar IDs por memória.
Em 2026-09-09: ASVS 5.0.0, OWASP Top 10:2025 e API Security Top 10:2023 são as referências consultadas.
Revalidar releases na tarefa, preservar versão no relatório e usar a edição WSTG correspondente aos testes escolhidos.

## Artefato publicado com REA

Usar para conferir o que o build entrega ao navegador, não só o código-fonte:

- Diretório de build ou bundle baixado: `analyze_javascript_application` para source maps expostos, rotas,
  endpoints internos e segredos embutidos.
- HAR ou captura mitmproxy do escopo autorizado: `inspect_web_network_capture` para respostas com dados excessivos.
- Página aberta pelo revisor com CDP em loopback: `list_browser_targets`; observação passiva, sem interagir.

Requer o servidor MCP `rea` (pacote `rea-agents`). Ausente: rodar
`npx -y rea-agents@latest doctor --client <claude_code|codex> --json` e registrar a inspeção como não executada;
não alterar a configuração do agente sem plano e aprovação. Cada conclusão cita o Evidence ID retornado.
