# Arquitetura web

## Renderização e fronteiras

Next.js App Router é candidato para renderização no servidor, SEO e integração full stack.
Vite com React é candidato para SPA; escolher React Router ou TanStack Router por contrato e não usar ambos.
Não presumir SPA quando há indexação necessária, nem adicionar servidor próprio a uma aplicação estática sem motivo.
Server Components e módulos de servidor não expõem credenciais ao cliente; use client delimita a parte interativa.
Server Actions/handlers são entradas remotas: autenticar, autorizar por objeto/tenant e validar parâmetros no servidor.
Definir cache, revalidação e isolamento de dados pessoais explicitamente; comportamento padrão varia por release.
Configuração pública e env privado são contratos separados. NEXT_PUBLIC_/VITE_ não podem conter segredos.

## Estado e contratos

TypeScript strict e schemas Zod nas fronteiras; tipos inferidos do schema evitam DTOs duplicados divergentes.
React Hook Form para formulários com estado/validação complexos; controles simples não exigem abstração adicional.
TanStack Query para cache e mutações cliente quando houver essa necessidade; não duplicar o mesmo cache em Zustand.
Escolher fonte de verdade para filtros, paginação e busca; URL representa estado compartilhável quando pertinente.
Mutações definem invalidação, erro, repetição e rollback otimista; idempotência real pertence ao servidor.
Datas, dinheiro, locale, timezone e mensagens são contratos explícitos; chaves de tradução estáveis.

## Dados e ORM

Aplicação full stack com banco relacional usa PostgreSQL e ORM tipado por padrão, com ADR do driver e deployment.
Prisma estável é candidato por schema/client/migrations; Drizzle é alternativa para controle próximo ao SQL tipado.
Não resolver Prisma latest cegamente se o registry apontar release candidate.
SPA que consome API não importa ORM ou credenciais de banco; documentar qual backend é responsável pela persistência.
Schema, índices, constraints, transações, isolamento e tenant não ficam implícitos no ORM.
Paginação é limitada e determinística; testar N+1, concorrência, conflito de unicidade e autorização na query.
Migrations são revisadas e aplicadas por job controlado, sem reset ou schema push de desenvolvimento em produção.
Mudança incompatível usa expansão, migração e contração com plano para versões concorrentes e recuperação.
Prepared queries não autorizam objetos; ORM não impede mass assignment se o payload for espalhado sem allowlist.

## UI e manutenção

Tailwind estável atual para web, tokens semânticos e variantes tipadas; não gerar classes por concatenação arbitrária.
Arquivo CSS de entrada pode conter import/configuração do framework e tokens, sem regras avulsas de componentes.
Primitives de shadcn/ui podem usar Radix ou Base UI conforme a geração escolhida; verificar documentação e não misturar
APIs.
Construir o componente de domínio por composição; não copiar todos os componentes disponíveis antecipadamente.
Loading, vazio, erro, sucesso, acesso negado e envio em andamento fazem parte de cada fluxo aplicável.
URLs, mídia, conteúdo rico e uploads têm validação e política de segurança específicas.

## Fontes

- [Next.js](https://nextjs.org/docs/app/getting-started/installation).
- [Tailwind com Vite](https://tailwindcss.com/docs/installation/using-vite).
- [shadcn/ui](https://ui.shadcn.com/docs/installation).
- [TanStack Query](https://tanstack.com/query/latest/docs/framework/react/overview).
- [Zod](https://zod.dev/).
- [Drizzle](https://orm.drizzle.team/docs/overview).
- [Prisma](https://www.prisma.io/docs/orm).
