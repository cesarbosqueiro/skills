## Contrato de engenharia

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos. Conflito é defeito a corrigir.
Preservar requisitos existentes; justificar decisões na descrição da mudança ou em documento externo ao código.

- Máximo de 120 caracteres por linha, contando indentação; a indentação do projeto define a largura da tabulação.
- Arquivos de código próprios: até 300 linhas físicas, incluindo linhas vazias e docblocks.
- Classes: até 200 linhas físicas; funções, métodos e closures: até 40, incluindo assinatura e corpo.
- Até quatro parâmetros próprios, profundidade de controle até três e complexidade ciclomática até oito.
- Assinaturas impostas por API externa mantêm o contrato; extrair a implementação para unidades pequenas.
- Dividir por responsabilidade e contrato. Nunca fragmentar uma operação em helpers sem significado só para passar lint.
- Nomes descrevem conceito e ação: `sessionTimeout`, `accountingRecord`, `buildAccountingService`.
- Proibir identificadores de uma letra e abreviações próprias, inclusive loops, callbacks e parâmetros genéricos.
- Proibir nomes vagos como `data`, `result`, `temp`, `utils`, `helper` e métodos próprios `handle/process/execute`.
- Nomes impostos pela linguagem, pelo framework ou por contrato externo são preservados; locais seguem declarativos.
- Nenhum comentário explicativo, comentário inline, código comentado ou marcador de tarefa no código produzido.
- Somente docblocks necessários para tipos não expressáveis ou contrato público não expresso pela assinatura.
- Docblock não é lugar para narrar implementação, justificar supressão ou repetir nomes e tipos óbvios.
- Não inserir supressões inline. Corrigir código, configuração ou modelagem de dependência sem ocultar defeitos.
- Não escrever código incompleto. Fragmento documental deve declarar seu escopo; exemplo executável deve executar.
- Dependências de terceiros não são reformatadas. Arquivos gerados têm origem e exclusão explícitas no build.
- Migrações e artefatos gerados por CLI de ORM mantêm o nome emitido pela ferramenta; o corpo continua legível.
- Código gerado executável também respeita nomenclatura, ausência de comentários e 120 colunas no gerador.
- Lockfiles e artefatos opacos não são código autoral sujeito a tamanho de classe/função.

## Decisão antes da implementação

1. Identificar contrato observável, entradas, invariantes, efeitos, falhas e compatibilidade exigida.
2. Começar pela função ou classe coesa mais simples que resolve o caso.
3. Criar interface quando houver fronteira de IO, variação real ou contrato consumido independentemente.
4. Aplicar Strategy para algoritmos substituíveis; Adapter para fronteiras incompatíveis; Factory para criação válida.
5. Usar Repository, Builder, eventos, pipeline ou hierarquia somente quando o requisito precisar da capacidade.
6. Invariantes ficam explícitos em estrutura; configuração representa variação real. Não prever extensões hipotéticas.
7. Separar domínio, aplicação e adapters por dependência, sem impor a mesma árvore de pastas a todos os projetos.
8. Função pura pode depender de tipos concretos estáveis. Injeção não exige interface para cada objeto.

## Contratos operacionais quando aplicáveis

- Entrada: diferenciar ausente, nulo, vazio e inválido; validar antes de converter; limitar tamanho e profundidade.
- Erro: distinguir decisão de negócio, ausência normal, conflito, falha transitória e bug de programação.
- Preservar causa para diagnóstico; código público estável e mensagem traduzível sem segredo ou detalhe interno.
- Tempo, aleatoriedade, identificadores e IO entram por dependências controláveis quando afetam o contrato testado.
- Todo recurso possui dono, duração e caminho de liberação, inclusive em erro, timeout ou shutdown.
- IO tem timeout; repetição só para falha transitória e operação idempotente, com limite e backoff com jitter.
- Não duplicar retries em camadas sem orçamento total. Cancelamento e shutdown não viram sucesso silencioso.
- Escrita declara atomicidade; efeito externo obrigatório exige estratégia de entrega e deduplicação explícitas.
- Tenant e identidade vêm de contexto confiável, propagados também em jobs, mensagens, CLI e chaves de cache.
- Logs estruturados na borda, com correlação e causa; nunca segredo, payload integral ou campo de cardinalidade
  ilimitada.
- Dinheiro usa unidade monetária e escala explícitas; datas distinguem instante, data civil e fuso de apresentação.
- Mudança de API inclui nomes públicos, semântica de erro, serialização e política de compatibilidade.
- Contrato de fila declara nome, roteamento, prefetch, ack/nack, repetição, dead letter e formato da mensagem.

## Critério de entrega

Executar formatter em modo de checagem, lint, typecheck e testes do contrato na versão de Node declarada em `engines`.
Verificar também tamanho de arquivo/classe/função e nomenclatura; formatter não comprova esses limites.
Teste cobre sucesso, rejeição, falha e efeitos que não podem ocorrer. IO real roda em suíte própria de integração.
Fakes implementam contratos reais; contratos críticos são exercitados também no adapter concreto.
Build de produção executado a partir do artefato gerado, não do código fonte via loader de desenvolvimento.
Ferramenta ausente, teste não executado ou etapa pulada é resultado não verificado, nunca aprovação.

## Forma da resposta

O leitor tem pouco tempo e memória de trabalho curta. Respostas, relatórios e descrições de mudança seguem estas regras:

- Primeira linha: o que mudou ou a conclusão. Segunda: a próxima ação concreta, executável em poucos minutos.
- Português do Brasil, frases curtas, uma ideia por item; nenhuma frase de abertura, recapitulação ou fechamento.
- Trabalho com mais de um passo vira lista numerada; cada passo é uma ação limitada, sem "e depois" encadeado.
- Retomar o estado em toda resposta: etapa atual de N, o que terminou e o que vem a seguir.
- Mostrar o que passou a funcionar com algo verificável: comando, rota, fila, teste ou `arquivo:linha`.
- Listas de até cinco itens; mais itens são agrupados, com os mais relevantes primeiro.
- Estimativa de esforço em unidade concreta (minutos, horas, dias), nunca "um pouco de trabalho".
- Erro descrito por causa, local e correção, sem adjetivo. Status visível: ✅ feito, ❌ falhou, ⬜ falta fazer.
- Assunto paralelo encontrado no caminho fica para o fim, como pergunta separada.

## Versões e ferramentas

Reconsultar as releases estáveis na execução da tarefa; fixar as versões resolvidas no lockfile e no `engines`.
Usar Node em LTS ativo e rodar lint, typecheck e testes nessa mesma versão; CI e imagem usam a versão do `engines`.
Não adotar release ímpar de Node, beta ou release candidate como base de produção.
TypeScript estável atual: em 2026-09-09 a linha estável consultada era 7.0.2, com ferramentas que ainda exigem a API
TypeScript 6 usando os aliases oficiais lado a lado. Validar peer dependencies antes de elevar o compilador.

Base observada no projeto de referência `node-radius`, útil como ponto de partida, não como alvo fixo:

- Runtime: `engines.node` fixado em uma versão exata; yarn workspaces com lockfile único na raiz.
- HTTP: Fastify 5.x com `@fastify/formbody`, `@fastify/static` e OpenAPI servido por `@fastify/swagger`.
- Validação: Zod no boot e nas bordas. O projeto permanece em 3.23.8; projeto novo usa a major atual.
- Não misturar APIs de majors diferentes de Zod no mesmo pacote; a migração é uma mudança própria e validada.
- Persistência: TypeORM 0.3.x com DataSource único, entidades e migrações versionadas no pacote comum.
- Mensageria: AMQP por `amqplib`, com Redis e `LISTEN/NOTIFY` do Postgres como fontes alternativas de evento.
- Build: `tsup` para `dist`, `tsx` apenas em desenvolvimento, CLI e migração; produção executa `node dist/...`.
- Testes: Vitest com um config por pacote e `vite-tsconfig-paths` para resolver os aliases do tsconfig.
- Processo: `cluster` opcional por flag e PM2 em produção, com `PM2_HOME` explícito fora do home do usuário.

Decorator de ORM exige `experimentalDecorators` e `emitDecoratorMetadata` e importa `reflect-metadata` uma única vez,
no boot. Pacote que não usa ORM não habilita essas opções.

## Configuração

Copiar os dois assets para a raiz do projeto antes de executar os comandos abaixo.

- [assets/tsconfig.json](assets/tsconfig.json): perfil Node com `module: NodeNext`, strict ampliado e alias `@/*`.
- [assets/eslint.config.mjs](assets/eslint.config.mjs): flat config com análise tipada e os limites reais deste
  contrato.
- Prettier com `printWidth: 120`, `tabWidth: 2`, `singleQuote: true` e `semi: true`; `max-len` é o limite rígido.
- Preservar a mesma largura de indentação no formatter e na contagem de colunas do lint.
- A regra de comentários aceita só sintaxe de docblock; a revisão decide se cada docblock é necessário.
- `id-length` detecta letras isoladas; clareza semântica e abreviações também são responsabilidade da revisão.
- Em monorepo, cada pacote tem tsconfig e config de teste próprios; lint e formatter rodam a partir da raiz.
- Excluir dependência e artefato opaco por caminho explícito. Não excluir código humano inteiro para calar alertas.

```sh
yarn install --frozen-lockfile
yarn exec -- tsc --noEmit
yarn exec -- eslint . --max-warnings 0
yarn exec -- prettier . --check
yarn exec -- vitest run
yarn build
```

Projeto usa um só package manager; com npm ou pnpm, trocar os prefixos mantendo instalação por lockfile.
Validar a configuração de lint com uma fixture positiva e fixtures negativas de comentário, nome curto e linha longa.
Não rebaixar regra para acomodar framework incompatível; registrar a limitação concreta e corrigir a integração.

## Fontes

- [Node.js releases](https://nodejs.org/en/about/previous-releases).
- [TypeScript 7](https://devblogs.microsoft.com/typescript/announcing-typescript-7-0/).
- [Compatibilidade typescript-eslint](https://typescript-eslint.io/users/dependency-versions/).
- [Fastify](https://fastify.dev/docs/latest/).
- [Zod](https://zod.dev/).
- [TypeORM DataSource](https://typeorm.io/data-source).
- [Vitest](https://vitest.dev/guide/).
