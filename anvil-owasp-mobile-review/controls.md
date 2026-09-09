# Pontos de inspeção mobile

## Armazenamento, criptografia e privacidade

Verificar tokens, dados sensíveis e chaves em armazenamento local, backups, logs, screenshots e notificações.
Preferir Keychain/Keystore via bibliotecas mantidas; avaliar acesso, rotação, limpeza e comportamento após reinstalação.
Biometria precisa ser vinculada ao recurso protegido quando o contrato exigir; uma tela de sucesso não prova essa
proteção.
Verificar permissões mínimas, SDKs de analytics, consentimento e coerência entre coleta real e declaração do produto.
Criptografia de banco local requer política de chave; ORM não é criptografia e ofuscação não transforma segredo em
seguro.

## Identidade e rede

Cliente público não contém segredo de servidor; inspecionar EXPO_PUBLIC_, config, bundles e assets.
Autorização real pertence ao backend; rota protegida, flag local ou verificação de root não substituem controle remoto.
Validar sessões, expiração, logout, revogação e cache/fila isolados entre contas e tenants.
OAuth/OIDC usa mecanismos mantidos e PKCE conforme o fluxo; validar redirects e vínculo da resposta à sessão iniciadora.
TLS valida servidor; avaliar exceções de tráfego claro no artefato de produção e confiança indevida em certificados.
Pinning depende da ameaça e da capacidade de rotação/recuperação; não exigir sem ADR nem desligar validação como
solução.

## Plataforma e código

Testar deep links, custom schemes, App/Universal Links, componentes exportados e parâmetros vindos de outros apps.
WebView define origem, navegação, bridge e conteúdo permitido; não expor métodos nativos a conteúdo não confiável.
Código de produção não mantém debugging, endpoints internos ou permissões herdadas sem necessidade.
Avaliar dependências nativas e JS, origem do build, assinatura, armazenamento de credenciais e configuração de
distribuição.
Resiliência contra análise/adulteração segue risco documentado; cliente comprometido nunca é autoridade final de
negócio.

## Expo e persistência offline

Comparar permissões/plugins no app config com artefato resultante do prebuild e do build efetivo.
EAS Update tem runtimeVersion compatível, canais separados, acesso controlado, estratégia de assinatura e recuperação.
Segredo em variável de build pode acabar embutido: inspecionar onde o valor é usado, não confiar no nome da variável.
Fila offline não pode reaplicar operação sob outra identidade; replay e duplicação são verificados no servidor.
Migrations SQLite via ORM devem preservar dados e tratar falha; não aceitar reset silencioso como recuperação.
Expo Go e export JS não comprovam o comportamento de assinatura, storage nativo, biometria ou update em release.

## Cobertura

Organizar a matriz pelos grupos MASVS: storage, crypto, auth, network, platform, code, resilience e privacy.
Mapear IDs de controles e testes apenas após verificar fonte/revisão; não transformar esta lista em ID oficial
inventado.
Registrar não aplicável com motivo e não verificado com a evidência faltante.

## Fontes

- [MASVS](https://mas.owasp.org/MASVS/).
- [MASTG](https://mas.owasp.org/MASTG/).
- [Expo SecureStore](https://docs.expo.dev/versions/latest/sdk/securestore/).
- [RuntimeVersion Expo](https://docs.expo.dev/eas-update/runtime-versions/).
