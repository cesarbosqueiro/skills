# Revisão de engenharia das skills

Data: 2026-09-09. Escopo: documentação e auxiliares locais deste diretório.
Nenhuma skill foi instalada ou registrada no Codex ou no Claude.
Este relatório serve para revisão humana; não é dependência normativa de nenhuma skill.

## Organização independente

As sete skills originais foram revisadas e três especialidades extraídas. Cada pacote contém seu contrato completo,
referências locais e critérios de entrega. O contrato comum está reproduzido nos respectivos arquivos quality.md.
Essa duplicação é intencional para permitir distribuição isolada; mudanças futuras devem revisar cada cópia afetada.
Nenhuma skill exige carregar outra skill, ADR externo ou documento de um produto específico.

- [PHP atual](anvil-php/SKILL.md): domínio, bibliotecas e aplicações PHP sem Laravel.
- [PHP 7.4](anvil-php-74/SKILL.md): compatibilidade estrita com esse runtime.
- [PHP 8.0](anvil-php-80/SKILL.md): compatibilidade estrita com esse runtime.
- [Go](anvil-go/SKILL.md): serviços e bibliotecas, com mínimo contratado separado do toolchain atual.
- [Laravel](anvil-laravel/SKILL.md): aplicações do framework e suas fronteiras de execução.
- [TypeScript e React](anvil-typescript-react/SKILL.md): aplicações gerais sem dependência de builder.
- [C e criptografia](anvil-c-crypto/SKILL.md): core nativo, memória e contratos criptográficos.
- [Application builder](anvil-application-builder/SKILL.md), nova: schema, editor, runtime e geração de aplicações.
- [Extensões Zend](anvil-php-zend-extension/SKILL.md), nova: ABI, ciclo de vida e integração PHP/C.
- [Proteção de código PHP](anvil-php-code-protection/SKILL.md), nova: transformação, loader e compatibilidade.

## Padrões definidos

- Linhas: máximo de 120 caracteres, contando indentação; tabulação ocupa quatro colunas.
- Arquivos autorais: até 300 linhas físicas; classes: até 200; funções, métodos e closures: até 40.
- Até quatro parâmetros próprios, profundidade de controle três e complexidade ciclomática oito.
- Nomes declarativos, inclusive receivers, loops e parâmetros genéricos; sem letras isoladas ou abreviações próprias.
- Nenhum comentário de implementação, inline, supressão ou código comentado; somente docblocks necessários.
- Contratos externos preservam nomes e assinaturas obrigatórios; implementações locais continuam pequenas e claras.
- Interfaces, factories, repositories, pipelines e outros padrões exigem uma necessidade concreta.
- Contratos explícitos para validação, erros, recursos, cancelamento, repetição, idempotência e isolamento de tenant.
- Dependências e artefatos opacos têm exclusão explícita; não se usa exclusão para esconder código autoral inválido.
- Formatter, lint, análise estática e testes são etapas diferentes. Etapa ausente não equivale a aprovação.

## Correções por especialidade

### PHP atual, 7.4 e 8.0

Separados os contratos da linguagem e das ferramentas que podem executar em outro runtime.
Removidas garantias incorretas de imutabilidade profunda, hierarquias fechadas e prova por PHPDoc.
Conversões não podem transformar entrada inválida em valor válido silenciosamente.
Pipeline tornou-se decisão contextual, com ordem, empate, rejeição e finalização definidos quando adotado.
Interfaces e classes intermediárias deixaram de ser exigidas sem uma fronteira ou variação real.
Os perfis legados preservam sintaxe suportada e exigem verificação no runtime-alvo.
PHPCS tem ruleset explícito de comprimento; PHPStan usa nível max e inclui os testes.

### Go

Removidas exigências de receivers curtos e comentários automáticos incompatíveis com a política solicitada.
Definidos contratos distintos para erro, ausência e decisão de negócio, além de zero value, typed nil e ownership.
Contexto, concorrência limitada, cancelamento, resultados parciais e shutdown têm critérios verificáveis.
O mínimo da biblioteca deve ser testado com toolchain fixado, sem atualização automática mascarando compatibilidade.
O asset golangci-lint v2 é independente e deve ser copiado para .golangci.yml antes dos comandos documentados.

### Laravel

Separados domínio puro e aplicação que pode usar Eloquent, transações e serviços do framework.
DTO não depende de Request; autorização e tenant precisam existir também em jobs, CLI e demais entradas.
Esclarecidas as diferenças entre afterCommit, listener enfileirado, outbox, unicidade de job e idempotência de negócio.
Definidos timeout, retry_after, efeitos externos e teste de falha entre execução e confirmação.
Pint, Larastan, PHPStan e Pest usam versões compatíveis com o PHP escolhido; PHPCS complementa comprimento de linha.

### TypeScript e React

Removidos acoplamentos ao produto builder e ao design system de uma aplicação específica.
Mantidos contratos para estado, efeitos, fronteiras externas, acessibilidade e testes de comportamento.
Configuração tipada de ESLint aplica comprimento, tamanho, parâmetros, profundidade, complexidade, nomes e comentários.
TypeScript 7 usa compilador atual; ferramentas que ainda precisam da API TypeScript 6 usam aliases oficiais separados.
O teste real de instalação detectou peer incompatível entre eslint-plugin-jsx-a11y 6.10.2 e ESLint 10.
ESLint 9 está fora de manutenção; o perfil mantém ESLint 10 e não força instalação do plugin incompatível.
Acessibilidade requer axe/Playwright, teclado e revisão semântica; isso não é equivalente ao lint estático JSX ausente.
A integração de lint JSX deve ser reavaliada quando houver suporte mantido compatível.

### C e criptografia

Separados core criptográfico, Zend e proteção PHP em pacotes próprios.
Corrigidas afirmações sobre unions, parâmetros array, enumerações, MACs e garantias de assert estático.
Definidos comprimento versus capacidade, ownership, limpeza de buffers e contrato de nonce por algoritmo.
Hardening distingue executável e biblioteca compartilhada; sanitizers usam builds separados.
Triagem textual de APIs perigosas é apresentada como triagem, sem promessa de prova de segurança.
CTest sem testes e lista vazia de vetores criptográficos agora falham nos auxiliares.

### Application builder

Documentados schema versionado, ownership de arquivos, geração determinística, publicação e falha parcial.
Editor, runtime e gerador possuem limites explícitos; metadados de geração ficam fora de comentários no código.
O pacote contém configuração TypeScript própria, sem exigir a skill genérica de React.

### Extensões Zend

Documentados ABI, zval, referências, transferência de ownership, hooks e ciclo de vida por request/processo.
Corrigidas premissas sobre preload e opções OPcache removidas.
Scaffold gera uma extensão mínima funcional, com arginfo e PHPT, sem placeholders de lifecycle.
A validação de carregamento detectou a ausência de config.h; o scaffold foi corrigido e recompilado.

### Proteção de código PHP

Documentados limites de ameaça, compatibilidade Reflection/DI, loader, stubs e publicação de artefatos.
O gerador de stubs foi dividido em responsabilidades pequenas e submetido a PHPStan max.
Preserva defaults declarativos, aliases necessários ao PHPDoc, enums, propriedades promovidas e assinaturas.
Remove corpos de funções, métodos e property hooks; rejeita construções não suportadas em vez de perder API
silenciosamente.
Percorre diretórios, rejeita symlinks, verifica sintaxe e 120 colunas antes de publicar o diretório completo.
Saída existente é rejeitada; instâncias cooperativas usam lock por destino. O diretório pai precisa ser confiável.
Parada forçada pode exigir limpeza manual de staging/lock após verificar que não há processo ativo.
Os stubs são artefatos de análise, não substitutos executáveis da implementação original.

## Revalidação executada

- Dez pacotes aprovados pelo quick_validate.py do skill-creator.
- Links Markdown locais existentes e linhas autorais verificadas em até 120 colunas, excluindo vendor e lockfiles.
- Configuração golangci-lint validada pelo binário 2.13.2 com config verify.
- TypeScript 7.0.2: typecheck de fixture aprovado; ESLint 10: fixture válida aceita e comentários/nomes curtos
rejeitados.
- Dependências JavaScript instaladas sem --force ou --legacy-peer-deps; ESLint executado com Node 24 temporário.
- PHPStan 2.2.13 nível max: gerador e suas classes sem erros.
- PHPCS 4.0.4: gerador aprovado no ruleset de comprimento; fixture acima de 120 rejeitada.
- ShellCheck dos auxiliares Bash aprovado; triagem C aceitou fonte limpa e rejeitou API proibida.
- KAT runner rejeitou lista vazia de vetores.
- Extensão gerada compilada, carregada e aprovada em um PHPT no PHP 8.4.24 CLI Linux.
- Doze cenários do gerador aprovados: defaults, hooks, parâmetros, código condicional, código executável,
  default não suportado, linha excessiva, aliases PHPDoc, enum, promoção, falha sem publicação parcial e symlink.

## Limites da evidência

As validações acima não representam execução de aplicações completas nas dez stacks.
Não foram executadas suítes de aplicações Go/Laravel, matriz PHP 7.4/8.0, browser/a11y ou matriz Zend NTS/ZTS/SAPIs.
O pipeline completo de sanitizers não foi executado: clang-tidy e cppcheck não estão disponíveis neste ambiente.
A carga opcional de aceleração do PHPStan emitiu aviso neste runtime; a análise terminou sem erros.
Métricas estruturais não cobertas pelos assets precisam de verificador AST/token no projeto e revisão semântica.
As skills exigem essas etapas, mas não alegam que formatters implementam verificações que não possuem.
Versões citadas registram a consulta desta data; a última estável e sua compatibilidade devem ser rechecadas a cada
tarefa.
Fontes oficiais e comandos específicos estão nos documentos locais de cada pacote.

## Expansão do catálogo: projetos, interfaces e segurança

Em 2026-09-09 foram acrescentadas seis skills independentes, totalizando dezesseis pacotes locais:

- [anvil-project-discovery](anvil-project-discovery/SKILL.md): entrevista crítica, brief, glossário e ADRs.
- [anvil-expo](anvil-expo/SKILL.md): aplicações mobile, matriz do SDK, dados locais, segurança e distribuição.
- [anvil-frontend](anvil-frontend/SKILL.md): composição web com React, framework, Tailwind, componentes e ORM no
  backend.
- [anvil-screen-design](anvil-screen-design/SKILL.md): fluxos, tokens, estados, acessibilidade e handoff implementável.
- [anvil-owasp-web-review](anvil-owasp-web-review/SKILL.md): revisão web/API com ASVS, WSTG e Top 10.
- [anvil-owasp-mobile-review](anvil-owasp-mobile-review/SKILL.md): revisão iOS/Android com MASVS e MASTG.

A [decisão de organização](docs/adr/0001-expansao-das-skills-anvil.md) registra escopo, alternativas e consequências.
Nenhuma instalação ou registro foi realizado em agentes. As referências grill foram incorporadas como procedimento
local.
Os novos pacotes incluem ADRs obrigatórios por área de decisão, tipagem estrita, UI por framework/tokens e ORM onde há
banco.
Acesso a banco remoto não ocorre no cliente; um produto sem necessidade de persistência não ganha banco artificialmente.

### Pesquisa e compatibilidade

A consulta confirmou Expo SDK 57 e sua matriz própria; não se transfere a versão React do web diretamente ao mobile.
NativeWind stable consultado é 4.2.6; documentação v5 ainda indica preview. A combinação precisa de build nativo no
projeto.
O registry consultado para Prisma latest retornou 8.0.0-rc.13: as skills rejeitam RC mesmo sob a tag latest.
ASVS 5.0.0, Top 10:2025 e API Top 10:2023 orientam web; MASVS/MASTG são fixados por release/revisão em cada avaliação.
As fontes primárias estão nos pacotes e no ADR; escolhas são defaults de engenharia, sem alegação de ranking de mercado.

### Validação desta expansão

Os seis metadados foram aprovados pelo quick_validate.py. Links internos e limites de linha foram revisados.
Os três assets ESLint foram executados com Node 24 e ESLint 10: fixture válida aceita em todos.
Fixtures com comentário de implementação e parâmetro genérico de uma letra foram rejeitadas nos três perfis.
A configuração Expo inclui tsconfig próprio; sua integração com SDK, build nativo e E2E depende do projeto-alvo.
Não foram criados apps completos, arquivos Figma nem executados scanners contra aplicações reais.
Revisão documental cobriu entrevista sem resposta, ausência de persistência, release preview, dependência incompatível,
projeto com decisões já aceitas, design estático e avaliação mobile sem binário; esses cenários não são testes E2E.

## Expansão do catálogo: design system e engenharia de UI

Em 2026-09-13 foi acrescentado um décimo sétimo pacote local:

- [anvil-tactile-ui](anvil-tactile-ui/SKILL.md): design system, arquitetura de componentes (primitives,
  composite, domain, layout), tokens, a linguagem visual fixa Tech Tactile / Industrial Developer UI, motion,
  estados/feedback, responsividade, acessibilidade, testes e checklist de revisão para UI web operacional.

A [decisão de criação](docs/adr/0002-skill-anvil-tactile-ui.md) registra contexto, alternativas, escolha e
consequências, incluindo a separação entre princípios universais (reutilizáveis fora desta estética) e a
linguagem visual fixa do pacote. Nenhuma instalação em agente remoto ou registro externo foi realizada; o pacote
segue local, com symlink em `~/.claude/skills/anvil-tactile-ui` no mesmo padrão dos demais.

### Pesquisa e compatibilidade

A pesquisa desta expansão reaproveitou React 19.3.0/TypeScript 7.0.2/ESLint 10.10.0/Vitest 5.0.0 já validados na
expansão anterior e consultou fontes oficiais adicionais específicas de UI: Next.js 16.3.x (Active LTS desde
2025-10-22), Tailwind CSS 4.3.x, o pacote `motion` 13.x (sucessor de `framer-motion`), Storybook 10.6.0
(ESM-only), a migração de shadcn/ui para Base UI como default em 2026-07 (Radix continua suportado), TanStack
Query 5.102.x, TanStack Table v9, React Hook Form 7.66+/Zod 4.1.x e `@axe-core/playwright` 4.13.x. Nenhuma versão
alpha/beta/rc/canary foi adotada como estável.

### Validação desta expansão

Metadados de `SKILL.md` aprovados por `quick_validate.py` do skill-creator, executado num ambiente Python
isolado (venv local com PyYAML, sem alterar o Python do sistema). Links internos Markdown revisados manualmente
contra os arquivos do pacote; nenhum link quebrado. Os assets `eslint.config.mjs` e `tsconfig.json` são cópias
dos assets já validados na expansão anterior, não configuração nova. Não foi criada aplicação completa, não
foram gerados componentes `.tsx` executáveis nem executado Storybook/Playwright reais nesta tarefa; a cobertura
de exemplo é só a prosa normativa e os templates dos arquivos de referência.

## Expansão do catálogo: documentação de entrega de cartão

Em 2026-10-07 foi acrescentado um décimo oitavo pacote local:

- [anvil-code-review-docs](anvil-code-review-docs/SKILL.md): documentação de entrega de cartão Jira para bugfix,
  feature, hotfix e refactor, a partir do cartão, do MR do GitLab e do diff da branch.

A [decisão de criação](docs/adr/0003-skill-anvil-code-review-docs.md) registra a unificação das skills de bugfix e
feature, a derivação do cartão pela branch e o bloqueio da geração quando o escopo do cartão está incompleto.
O pacote não contém scripts próprios: usa os de `.windsurf/skills/` do projeto-alvo por caminho relativo.

### Validação desta expansão

Links internos e limite de 120 colunas revisados. Templates conferidos contra os templates de MR do projeto-alvo.
Não houve execução contra cartão Jira e MR reais; a coleta depende de `auth.json` configurado no projeto-alvo.

## Expansão do catálogo: análise de retrabalho

Em 2026-10-08 foi acrescentado um décimo nono pacote local:

- [anvil-rework-analysis](anvil-rework-analysis/SKILL.md): investigação de retrabalho em cartão Jira, com commit e
  cartão de origem, intenção da alteração e verificação de regressão contra os cartões anteriores do mesmo fluxo.

A [decisão de criação](docs/adr/0004-skill-anvil-rework-analysis.md) registra o caso IPTEC-12782 que originou o
método e a separação em relação à documentação de entrega. O pacote não contém scripts próprios.

### Validação desta expansão

Links internos e limite de 120 colunas revisados. Não houve execução isolada contra outro cartão.

## Expansão do catálogo: PHP clear

Em 2026-11-24 foi acrescentado o pacote local:

- [anvil-php-clear](anvil-php-clear/SKILL.md): PHP 8.0+ com contrato por interface, classes finais, factories,
  builders, PHPDoc de arrays e cinco analisadores com cobertura mínima de 99%.

A [decisão de criação](docs/adr/0009-skill-anvil-php-clear.md) registra o estilo extraído de um projeto de
referência sem vínculo com ele, as divergências deliberadas do contrato comum e a troca do piso 7.4 por 8.0.

### Validação desta expansão

Esqueleto dos assets aprovado em PHP 8.4 por PHP CS Fixer, phpcs, PHPCompatibility, PHPMD, PHPStan max, Psalm 6
e PHP Insights; 26 testes PHPUnit aprovados em 8.0 (Docker, 100% de linhas), 8.4 e 8.5.
Fixture negativa rejeitada nas treze violações testadas; `mixed` nativo e CaptainHook ficaram sem verificação.

## Pint estrito e Laravel clear

Em 2026-12-01 as skills PHP passaram a usar Pint como único formatter, com regime estrito em projeto novo e
tolerante em projeto em andamento. `anvil-laravel` incorporou o padrão clear em
[clear-design.md](anvil-laravel/clear-design.md), com seção de proporcionalidade contra abstração sem requisito,
e ganhou assets de Pint, PHPCS, Larastan, PHPMD e teste de arquitetura Pest.
A [decisão](docs/adr/0010-pint-estrito-e-laravel-clear.md) registra presets, alternativas e verificação.

### Validação desta expansão

Laravel 13.45.0 novo aprovado em todas as etapas, com cobertura de 100% medida em container PHP 8.4 com PCOV.
Esqueleto clear aprovado com Pint no lugar do PHP CS Fixer. Saída do preset `psr12` aprovada em PHP 7.4.
CaptainHook e matriz PHP 8.0 do clear não foram reexecutados nesta mudança.
