---
name: anvil-owasp-mobile-review
description: >-
  Revisar segurança iOS/Android e Expo com MASVS, MASTG, evidência de artefatos e decisões em ADRs.
---

# Revisão OWASP de aplicações mobile


Use para revisar código, configuração, integração nativa e artefatos de apps iOS/Android, incluindo Expo.
Escopo independente: o cliente e as chamadas observáveis ao backend; API completa exige escopo de revisão próprio.

## Fluxo

1. Ler [quality.md](quality.md), [review.md](review.md), decisões existentes e configuração de release.
2. Identificar plataformas, versões, capacidades nativas, dados sensíveis e fronteiras de confiança.
3. Fixar release/revisão MASVS e MASTG, selecionar controles e percorrer [controls.md](controls.md).
4. Combinar código e configuração com artefato release e comportamento em ambiente autorizado quando disponíveis.
5. Triar resultados e entregar [assets/security-report.md](assets/security-report.md) e propostas de ADR pertinentes.

Código JS não prova configuração final de Manifest, entitlements, assinatura, SDKs nativos ou proteção de armazenamento.
Sem binário/dispositivo, concluir revisão estática com limitações explícitas; não fingir teste dinâmico.
Usar os grupos MASVS e procedimentos MASTG atuais com identificadores verificados na fonte.
Não transportar níveis antigos MASVS L1/L2/R como classificação vigente nem tratar Top 10 Mobile como checklist
completo.

## Artefato release com REA

Usar quando houver APK, IPA, AAB extraído ou `.app` do build de release autorizado:

- Android: `inspect_android_package` para Manifest, permissões, componentes exportados e `debuggable`;
  `search_android_classes` e `inspect_android_method` para armazenamento, TLS e chaves.
- iOS: `open_binary` + `inspect_artifact`, depois `project_apple_application_graph` e `inspect_plist` para
  entitlements, ATS e extensões; `trace_dylib_resolution` para SDKs nativos realmente carregados.
- Bundle JS do Expo extraído do pacote: `analyze_javascript_application` para endpoints, chaves e source maps.
- Evidência do artefato prevalece sobre o código JS quando divergem; a divergência vira achado.

Requer o servidor MCP `rea` (pacote `rea-agents`). Ausente: rodar
`npx -y rea-agents@latest doctor --client <claude_code|codex> --json` e registrar a inspeção como não executada;
não alterar a configuração do agente sem plano e aprovação. Cada conclusão cita o Evidence ID retornado.
