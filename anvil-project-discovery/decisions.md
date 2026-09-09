# Matriz de decisões do projeto

Cada área precisa de referência a ADR; decisões relacionadas podem compartilhar documento.
Não aplicável é uma escolha fundamentada no ADR, não uma célula vazia.

| Área | Conteúdo a decidir |
| --- | --- |
| Produto | Usuários, problema, fluxo principal, fora de escopo, aceitação mensurável. |
| Domínio | Vocabulário, invariantes, estados, transições e propriedade dos dados. |
| Plataforma | Web, iOS, Android, dispositivos, OS/browser mínimo, SEO, offline. |
| Arquitetura | Fronteiras, dependências, contratos, módulos e razões para distribuição. |
| Stack | Runtime, framework, ferramentas, versões compatíveis, lockfile e manutenção. |
| UI | Biblioteca, tokens, navegação, estados, responsividade e acessibilidade. |
| Estado | Estado remoto/local, cache, invalidação, persistência e logout. |
| Dados | Banco e ORM, schema, migrations, concorrência, índices, backup e restauração. |
| Identidade | Provedor, sessões, autorização por objeto/tenant, revogação e recuperação. |
| Integrações | API, schemas, versionamento, limites, retries, idempotência e webhooks. |
| Segurança | Ameaças, controles OWASP, segredos, supply chain e tratamento dos riscos. |
| Privacidade | Coleta mínima, finalidade, retenção, exportação e exclusão. |
| Qualidade | Lint, tipagem, contratos, testes de integração, E2E e evidência de aprovação. |
| Operação | Ambientes, CI/CD, métricas, alertas, SLOs, rollback, custo e responsáveis. |

## Defaults candidatos, sujeitos a ADR

Web com SSR/SEO: React, Next.js App Router, TypeScript strict, Tailwind e shadcn/ui.
Web SPA com API independente: React, Vite, roteador mantido escolhido explicitamente e a mesma política visual.
Mobile: Expo, Expo Router e React Native nas versões indicadas pelo SDK; styling por NativeWind compatível.
Persistência relacional nova: PostgreSQL com Prisma estável ou Drizzle escolhido por requisito de driver e deployment.
Backend Laravel usa Eloquent; backend Go com ORM usa opção mantida como Ent ou GORM conforme contrato do projeto.
Não impor ORM de Node a serviço de outra linguagem. Cliente browser/mobile consome API, não credenciais de banco remoto.
Persistência mobile local: SQLite via expo-sqlite e Drizzle; cache simples não obriga um banco local.
Auth: preferir provedor/protocolo mantido; não criar criptografia, assinatura ou autenticação própria sem requisito
real.
Não iniciar microserviços, event sourcing, CQRS, monorepo ou store global por antecipação.

Antes de adotar qualquer candidato, verificar documentação oficial, estabilidade, licença, runtime, peers e manutenção.
Se latest apontar para RC, escolher release estável mantida compatível e documentar a evidência.
