---
name: anvil-expo
description: >-
  Criar e evoluir apps iOS/Android com Expo, TypeScript estrito, UI por tokens, ORM local e ADRs.
---

# Engenharia mobile com Expo


Use para aplicações Expo/React Native. Este pacote define mobile e suas decisões sem depender de outra skill.
Para projeto novo, documentar brief e decisões antes do código; reutilizar decisões aceitas no projeto existente.

## Documentos

- [quality.md](quality.md): contrato, versões e validação.
- [architecture.md](architecture.md): rotas, dados, offline, identidade e publicação.
- [testing.md](testing.md): testes por camada e plataforma.
- [assets/adr-template.md](assets/adr-template.md): registro de decisões no projeto.

## Workflow

1. Ler contratos existentes e identificar OS, plataformas, offline, dados sensíveis e capacidades nativas.
2. Registrar ADRs de SDK/stack, navegação, UI, estado, armazenamento, auth, testes e distribuição.
3. Resolver última versão estável de Expo e usar React/React Native definidos por essa matriz.
4. Fazer uma fatia vertical pequena com tela, schema runtime, adapter tipado, estados de falha e teste.
5. Validar em development build e nos dispositivos/plataformas declarados antes de afirmar suporte.

Expo Go não comprova integração de biblioteca nativa, biometria, push ou comportamento de release.
Não incluir credenciais de servidor em EXPO_PUBLIC_, bundles, app config público ou assets.
Tela não consulta SQLite nem cliente HTTP diretamente; hooks de caso de uso coordenam adapters pequenos.

## Build de release com REA

Antes de publicar, inspecionar o APK/IPA gerado, não só o código:

- Android: `inspect_android_package` confirma Manifest final, permissões e componentes exportados.
- iOS: `open_binary` + `inspect_artifact` e `inspect_plist` confirmam entitlements e configuração final.
- Bundle JS extraído: `analyze_javascript_application` comprova ausência de segredo e de source map público.

Requer o servidor MCP `rea` (pacote `rea-agents`). Ausente: rodar
`npx -y rea-agents@latest doctor --client <claude_code|codex> --json` e registrar a inspeção como não executada;
não alterar a configuração do agente sem plano e aprovação. Cada conclusão cita o Evidence ID retornado.
