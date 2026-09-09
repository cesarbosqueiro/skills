# Contratos mobile

## Navegação e telas

Expo Router é o default; parâmetros e deep links são entrada não confiável e precisam de schema runtime.
Rotas protegidas controlam apresentação; servidor verifica autorização em cada operação e objeto.
Separar tela, componentes visuais, hooks de caso de uso e adapters por responsabilidade, sem camadas vazias.
Estado local fica no componente; TanStack Query cuida de estado remoto quando houver cache/sincronização a gerenciar.
Zustand só para estado cliente compartilhado real, sem duplicar cache remoto nem armazenar segredos.
Formulários complexos usam React Hook Form e Zod; erros locais e remotos têm associação explícita com os campos.
Definir safe areas, teclado, tamanho de fonte dinâmico, VoiceOver/TalkBack, tema e alvos de toque nos contratos visuais.

## Persistência e offline

Quando houver dados relacionais locais, usar expo-sqlite via Drizzle ORM, migrations versionadas e transações.
Não usar Prisma Client de servidor dentro do app mobile. Banco remoto pertence ao backend e tem ORM próprio.
Não colocar tokens em AsyncStorage, Zustand persistido ou SQLite sem proteção adequada ao segredo.
SecureStore guarda pequenos segredos com política de acesso e falha; não é backup de dados insubstituíveis.
Decidir limpeza de sessão, reinstalação, backup e mudança de biometria; testar diferenças iOS/Android.
Separar cache descartável e escrita pendente. Fila offline tem identificador idempotente, ordem e estado observável.
Definir conflito, deduplicação, versão do schema e reautenticação; conectividade detectada não prova que servidor
responde.
Sincronização valida ownership/tenant no servidor; limpar ou isolar caches e filas na troca de conta.
Migrations locais terminam antes de abrir telas dependentes; falha não pode resetar silenciosamente dados do usuário.
Testar upgrade de banco com dados existentes, interrupção e versão antiga do app diante de contrato novo do backend.

## Identidade e dispositivos

OAuth/OIDC usa fluxo suportado pelo provedor, PKCE e navegador do sistema; cliente público não guarda client secret.
Biometria local não substitui autorização do servidor. Refresh/logout/revogação têm política e corrida definidas.
Permissão é solicitada no contexto do recurso; tratar negada, restrita, revogada e retorno de configurações.
Notificação e deep link transportam identificadores mínimos; recuperar conteúdo após autenticação e autorização.
Callbacks, listeners e trabalho em background têm dono e cancelamento; suspensão do OS pode interromper execução.

## Distribuição

ADRs definem CNG/prebuild, plugins nativos, environments, app IDs, assinatura, CI, canais e rollback.
Não editar arquivos regenerados pelo prebuild sem decidir ownership e reprodutibilidade.
EAS Build/Update são opções documentadas; publicar, assinar ou enviar às lojas só no escopo autorizado da tarefa.
OTA depende de runtimeVersion compatível; mudança nativa exige binário novo e migração de rollout.
Definir assinatura de updates, revogação, auditoria, recuperação e compatibilidade entre versão OTA e banco local.
Source maps e símbolos ficam em armazenamento controlado para diagnóstico; logs não contêm tokens ou payload sensível.

## Fontes

- [Drizzle com Expo SQLite](https://orm.drizzle.team/docs/sqlite/connect-expo-sqlite).
- [SecureStore](https://docs.expo.dev/versions/latest/sdk/securestore/).
- [Runtime de updates](https://docs.expo.dev/eas-update/runtime-versions/).
