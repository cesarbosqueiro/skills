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
