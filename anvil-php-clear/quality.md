## Contrato de engenharia

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos. Conflito é defeito a corrigir.
Preservar requisitos existentes; justificar decisões na descrição da mudança ou em documento externo ao código.

- Máximo de 120 caracteres por linha, contando indentação; tabulação ocupa quatro colunas.
- Arquivos de código próprios: até 300 linhas físicas, incluindo linhas vazias e docblocks.
- Classes: até 200 linhas físicas; funções, métodos e closures: até 40, incluindo assinatura e corpo.
- Até quatro parâmetros próprios, profundidade de controle até três e complexidade ciclomática até oito.
- Assinaturas impostas por API externa mantêm o contrato; extrair a implementação para unidades pequenas.
- Dividir por responsabilidade e contrato. Nunca fragmentar uma operação em helpers sem significado só para passar lint.
- Nomes descrevem conceito e ação: `invoiceTotal`, `taxAmount`, `calculateInvoiceTotal`.
- Proibir identificadores de uma letra e abreviações próprias, inclusive loops, receivers e parâmetros genéricos.
- Proibir nomes vagos como `data`, `result`, `temp`, `utils`, `helper` e métodos próprios `handle/process/execute`.
- Nomes impostos pela linguagem ou por contrato externo são preservados; variáveis locais continuam declarativas.
- Nenhum comentário explicativo, comentário inline, código comentado ou marcador de tarefa no código produzido.
- Somente docblocks necessários para tipos não expressáveis ou contrato público não expresso pela assinatura.
- Docblock não é lugar para narrar implementação, justificar supressão ou repetir nomes e tipos óbvios.
- Supressão só em docblock do menor elemento, com nome exato da regra, quando assinatura imposta por contrato
  externo a exige ou o analisador comprova falso positivo; justificar na descrição da mudança.
- Proibidos `@phpstan-ignore`, `@psalm-suppress` genérico, `@codingStandardsIgnore`, `phpcs:disable` e baseline.
- Não escrever código incompleto. Fragmento documental deve declarar seu escopo; exemplo executável deve executar.
- Dependências de terceiros não são reformatadas. Arquivos gerados devem ter origem e exclusão explícitas no build.
- Código gerado executável também respeita nomenclatura, ausência de comentários e 120 colunas no gerador.
- Lockfiles e artefatos opacos não são código autoral sujeito a tamanho de classe/função.

## Decisão antes da implementação

1. Identificar contrato observável, entradas, invariantes, efeitos, falhas e compatibilidade exigida.
2. Começar pela função ou classe coesa mais simples que resolve o caso.
3. Todo serviço, factory, repository, gerenciador e regra nasce com interface; consumidor depende dela.
4. Aplicar Strategy para algoritmos substituíveis; Adapter para fronteiras incompatíveis; Factory para criação válida.
5. Usar Repository, Builder, eventos, pipeline ou hierarquia somente quando o requisito precisar da capacidade.
   Toda abstração passa pelo teste de proporcionalidade abaixo.
6. Invariantes ficam explícitos em estrutura; configuração representa variação real. Não prever extensões hipotéticas.
7. Separar domínio, aplicação e adapters por dependência, sem impor a mesma árvore de pastas a todos os projetos.
8. Value object final sem variação pode ser construído localmente; interface ainda tipa quem o recebe de fora.

## Proporcionalidade

Código bem arquitetado é o menor desenho que protege uma variação, fronteira ou invariante existente hoje.
Interface por serviço é o padrão clear; o resto do desenho precisa de requisito atual citável.

- Antes de criar factory, builder, proxy, registry, template method, pipeline ou hierarquia, nomear o requisito
  atual que ela atende. Sem requisito, não criar.
- Factory só quando a criação tem regra: validação, normalização, escolha de implementação ou dependência.
- Builder só com montagem incremental real ou quatro ou mais atributos opcionais.
- Hierarquia abstrata só com duas ou mais implementações reais compartilhando fluxo.
- Camada que só repassa a chamada sem alterar dado, regra ou aspecto é removida.
- Proibido prever extensão: parâmetro, hook, evento ou configuração sem consumidor presente.
- Na revisão, remover abstração sem requisito é melhoria válida e não quebra o padrão clear.

## Contratos operacionais quando aplicáveis

- Entrada: diferenciar ausente, nulo, vazio e inválido; validar antes de converter; limitar tamanho e profundidade.
- Erro: distinguir decisão de negócio, ausência normal, conflito, falha transitória e bug de programação.
- Preservar causa para diagnóstico; código público estável e mensagem traduzível sem segredo ou detalhe interno.
- Tempo, aleatoriedade e IO entram por dependências controláveis quando afetam o contrato testado.
- Todo recurso possui dono, duração e caminho de liberação, inclusive em erro ou cancelamento.
- IO tem timeout; repetição só para falha transitória e operação idempotente, com limite e backoff com jitter.
- Não duplicar retries em camadas sem orçamento total. Cancelamento não vira sucesso silencioso.
- Escrita declara atomicidade; efeito externo obrigatório exige estratégia de entrega e deduplicação explícitas.
- Tenant e identidade vêm de contexto confiável, propagados também em tarefas e chaves de cache.
- Logs estruturados na borda, correlação e causa; nunca segredo, payload integral ou métricas de cardinalidade
  ilimitada.
- Dinheiro usa unidade monetária e escala explícitas; datas distinguem instante, data civil e fuso de apresentação.
- Mudança de API inclui nomes públicos, semântica de erro, serialização e política de compatibilidade.

## Critério de entrega

Executar formatter em modo de checagem, lint, análise e testes do contrato na plataforma declarada.
Verificar também tamanho de arquivo/classe/função e nomenclatura; formatter não comprova esses limites.
Teste cobre sucesso, rejeição, falha e efeitos que não podem ocorrer. Testar IO real em suíte própria quando necessário.
Fakes implementam contratos reais; contratos críticos são exercitados também no adapter concreto.
Ferramenta ausente, teste não executado ou etapa pulada é resultado não verificado, nunca aprovação.

## Forma da resposta

O leitor tem pouco tempo e memória de trabalho curta. Respostas, relatórios e descrições de mudança seguem estas regras:

- Primeira linha: o que mudou ou a conclusão. Segunda: a próxima ação concreta, executável em poucos minutos.
- Português do Brasil, frases curtas, uma ideia por item; nenhuma frase de abertura, recapitulação ou fechamento.
- Trabalho com mais de um passo vira lista numerada; cada passo é uma ação limitada, sem "e depois" encadeado.
- Retomar o estado em toda resposta: etapa atual de N, o que terminou e o que vem a seguir.
- Mostrar o que passou a funcionar com algo verificável: comando, rota, teste ou `arquivo:linha`.
- Listas de até cinco itens; mais itens são agrupados, com os mais relevantes primeiro.
- Estimativa de esforço em unidade concreta (minutos, horas, dias), nunca "um pouco de trabalho".
- Erro descrito por causa, local e correção, sem adjetivo. Status visível: ✅ feito, ❌ falhou, ⬜ falta fazer.
- Assunto paralelo encontrado no caminho fica para o fim, como pergunta separada.

## Ferramentas PHP clear

Arquivos prontos em [assets](assets); copiar para a raiz do projeto e ajustar somente namespace e diretórios.

| Etapa | Ferramenta | Configuração |
| --- | --- | --- |
| Formatação | Pint, preset `psr12` com as regras do estilo | `pint.json` |
| Estilo e segurança | PHP_CodeSniffer, PSR-12, Slevomat, security-audit | `phpcs.xml` |
| Compatibilidade | PHPCompatibility a partir de 8.0 | script `compat` |
| Tipos | PHPStan `level: max`, strict-rules e extensão PHPUnit | `phpstan.neon` |
| Tipos e código morto | Psalm `errorLevel` 1 com `findUnusedCode` | `psalm.xml` |
| Design e tamanho | PHPMD com todos os rulesets | `phpmd.xml` |
| Métricas | PHP Insights com qualidade, arquitetura e estilo 100 | `phpinsights.php` |
| Testes | PHPUnit 9.6 estrito, cobertura mínima 99% | `phpunit.xml` |
| Hooks | CaptainHook: mensagem, pre-commit e pre-push | `captainhook.json` |

- `composer quality` executa `pint --test`, comentários, phpcs, compat, phpmd, phpstan, psalm e testes.
- `composer insights` fica fora do agregado quando a versão de runtime não for suportada pela ferramenta.
- O sniff de comentários não existe pronto: o script `comments` rejeita `//`, `#` e `/*` fora de docblock.
- Executar a suíte e o lint sintático no PHP 8.0 e na versão mais nova suportada; analisadores rodam em
  runtime de ferramentas separado (8.4), com `phpVersion: 80000` no PHPStan e `phpVersion="8.0"` no Psalm.
- Psalm 6 exige runtime 8.2+; PHPMD emite depreciações próprias em 8.5. Instalar ferramentas no runtime de
  ferramentas e validar a suíte num install separado com `config.platform.php` fixado em 8.0.
- Regras sem sniff disponível são revisadas à mão: interface por classe, ordem dos membros, nomes de acessores,
  traits sem acesso a estado da classe hospedeira e `mixed` nativo, que o Slevomat só barra em PHPDoc.
- Psalm 6 roda com `ensureOverrideAttribute="false"`: `#[\Override]` só passa a valer com piso 8.3.
- Commits seguem Conventional Commits: `feat(escopo): ...`, `fix(escopo): ...`, `chore(deps): ...`.
- Sem baseline. Ignore em configuração só para arquivo gerado, com origem identificada.

Comandos: `composer install`, `composer quality`, `composer fix`, `composer unittests`, `composer insights`.

## Pint

Pint é o único formatter. Consulta de 2026-12-01: Pint 1.32.3, que exige PHP 8.3+ no runtime de ferramentas;
a sintaxe do código continua limitada ao piso 8.0 porque o `pint.json` não ativa migração acima de `@PHP80Migration`.

Toda tarefa declara o regime na primeira resposta.

Projeto novo, estrito:

1. Copiar [assets/pint.json](assets/pint.json) para a raiz; nenhuma regra é removida ou relaxada.
2. `laravel/pint` em `require-dev`, versão resolvida no lockfile. Nunca Pint global ou de outra versão.
3. `pint --test` no repositório inteiro abre `composer quality`, o pre-commit e o CI; arquivo listado reprova.
4. `exclude`, `notPath` e `notName` só para arquivo gerado ou de terceiro, com origem identificada.
5. Ao corrigir, `phpcbf` roda antes e `pint` por último (`composer fix`).

Projeto em andamento, tolerante:

- Já usa Pint: seguir o `pint.json` existente; arquivo tocado sai formatado. Endurecer regras é mudança própria.
- Usa PHP CS Fixer ou outro formatter: manter o existente dentro de feature ou bugfix; não reformatar em massa.
- Adotar Pint é mudança dedicada `style: adotar pint`, só com formatação, com o hash em `.git-blame-ignore-revs`.
  Depois dela vale o regime estrito.
- Até a adoção, `pint --test --diff=main` verifica só o que mudou desde a branch base; `--dirty`, o não commitado.
- Relevar só quando não houver ação possível no escopo, dizendo qual regra, por quê e qual mudança a resolveria.
  Nenhum formatter executado é resultado não verificado, nunca aprovação.
Ferramenta não executada, versão não testada ou cobertura não medida é resultado não verificado, nunca aprovação.
