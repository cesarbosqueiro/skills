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
- Supressão só em docblock do menor elemento, com nome exato da regra, quando assinatura imposta pelo framework
  a exige ou o analisador comprova falso positivo; justificar na descrição da mudança.
- Proibidos `@phpstan-ignore`, `@psalm-suppress` genérico, `phpcs:disable`, `@codingStandardsIgnore` e baseline nova.
- Não escrever código incompleto. Fragmento documental deve declarar seu escopo; exemplo executável deve executar.
- Dependências de terceiros não são reformatadas. Arquivos gerados devem ter origem e exclusão explícitas no build.
- Código gerado executável também respeita nomenclatura, ausência de comentários e 120 colunas no gerador.
- Lockfiles e artefatos opacos não são código autoral sujeito a tamanho de classe/função.

## Decisão antes da implementação

1. Identificar contrato observável, entradas, invariantes, efeitos, falhas e compatibilidade exigida.
2. Começar pela função ou classe coesa mais simples que resolve o caso.
3. Action, serviço, gateway, factory com regra e regra de domínio nascem com interface (`clear-design.md`).
4. Aplicar Strategy para algoritmos substituíveis; Adapter para fronteiras incompatíveis; Factory para criação válida.
5. Usar Repository, Builder, eventos, pipeline ou hierarquia somente quando o requisito precisar da capacidade.
6. Invariantes ficam explícitos em estrutura; configuração representa variação real. Não prever extensões hipotéticas.
7. Separar domínio, aplicação e adapters por dependência, sem impor a mesma árvore de pastas a todos os projetos.
8. DTO, value object, enum e artefatos do framework não recebem interface. Toda abstração passa pelo teste de
   proporcionalidade de `clear-design.md`.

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


## Regime do projeto

Toda tarefa declara o regime na primeira resposta: projeto novo ou projeto em andamento.

- Projeto novo: criado nesta tarefa ou sem código de produção publicado. Todas as ferramentas abaixo entram
  estritas desde o primeiro commit, sem baseline, exclusão ou exceção.
- Projeto em andamento: preservar as ferramentas existentes; cada mudança deixa os arquivos tocados no padrão
  e nunca piora métrica, cobertura ou baseline. Relevar uma regra só quando não houver ação possível dentro do
  escopo, dizendo qual regra, por quê e qual seria a mudança dedicada para resolvê-la.

## Pint

Pint é o único formatter de PHP do projeto. Nenhum outro formatter roda sobre o mesmo código.

Projeto novo, estrito:

1. Copiar [assets/pint.json](assets/pint.json) para a raiz. Preset `laravel` com tipos estritos, comparação
   estrita, imports ordenados e `void_return`; nenhuma regra é removida ou relaxada.
2. `laravel/pint` em `require-dev`, versão resolvida no lockfile. Nunca Pint global ou de outra versão.
3. Rodar `vendor/bin/pint` uma vez sobre o esqueleto do framework e commitar o resultado antes da primeira feature.
4. `vendor/bin/pint --test` no repositório inteiro é a primeira etapa de `composer quality`, do pre-commit e do CI.
   Qualquer arquivo listado reprova a entrega.
5. `exclude`, `notPath` e `notName` só para arquivo gerado ou de terceiro, com origem identificada.
6. Ao corrigir, `phpcbf` roda antes e `pint` por último; Pint é a palavra final sobre formato.

Projeto em andamento, tolerante:

- Já usa Pint: seguir o `pint.json` existente. Arquivo tocado sai formatado. Endurecer regras é mudança própria.
- Não usa Pint ou usa outro formatter: não trocar nem reformatar em massa dentro de feature ou bugfix.
  Formatar só os arquivos alterados com o formatter existente.
- Adotar Pint é mudança dedicada `style: adotar pint`, só com formatação, sem lógica, com o hash registrado em
  `.git-blame-ignore-revs`. Depois dela vale o regime estrito.
- Até a adoção, `vendor/bin/pint --test --diff=main` verifica só o que mudou desde a branch base, e
  `--dirty` verifica alterações locais não commitadas.
- Runtime abaixo do exigido pelo Pint: rodar em runtime de ferramentas separado (container) ou manter o
  formatter atual. Nenhum formatter executado é resultado não verificado, nunca aprovação.

## Ferramentas

Copiar os arquivos de [assets](assets) para a raiz e ajustar somente diretórios e namespaces.
Consulta de 2026-12-01: Laravel 13.45.0, Pint 1.32.3 (PHP 8.3+), Larastan 3.15.0, PHPStan 2.3.7,
PHP_CodeSniffer 3.13.6, Slevomat 8.22.1, PHPMD 2.15.0 e Pest 5.3.7 (PHP 8.4+, PHPUnit 13).
Reconfirmar as últimas estáveis antes de iniciar projeto ou migração. Não instalar Pest 5 em runtime 8.3.

| Etapa | Ferramenta | Configuração |
| --- | --- | --- |
| Formatação | Pint, preset `laravel` estrito | `pint.json` |
| Regras que o Pint não cobre | PHPCS com Slevomat: 120 colunas, `final`, `mixed`, supressões | `phpcs.xml` |
| Tipos | Larastan `level: max` com strict-rules, incluindo testes | `phpstan.neon` |
| Design e tamanho | PHPMD: complexidade 8, método 40, classe 200, parâmetros 4 | `phpmd.xml` |
| Arquitetura | Pest arch: `strict_types`, Action sem Facade, domínio sem framework | `tests/Unit/ArchTest.php` |
| Testes | Pest com cobertura mínima de 99% em `app` | `composer coverage` |

- `phpcs.xml` não carrega `PSR12`: formato é do Pint. Os dois juntos convergem num Laravel novo; conflito entre
  eles é defeito de configuração, nunca motivo para desligar o Pint.
- PHPMD exclui `StaticAccess`: Facades em rotas, migrations e providers são idiomáticas. A proibição de Facade em
  Action e domínio é aplicada pelo teste de arquitetura.
- `strictRules.dynamicCallOnStaticMethod` fica desligado: `$this->assert...` é a forma dos testes.
- Teste de arquitetura usa a forma `arch('...', function (): void { expect(...)... })`; a forma encadeada
  `arch()->expect()` não é entendida pelo PHPStan. Fica em `tests/Unit`, dentro de uma suíte do `phpunit.xml`.
- Sem `static_lambda` no Pint e sem `StaticClosure` no PHPCS: closures de teste Pest, `state()` de factory e
  macros recebem bind do framework, e closure estática quebra em runtime.
- Regras sem ferramenta são revisadas à mão: interface por Action e factory, ordem dos membros, nomes e
  proporcionalidade.
- Comentários: o script `comments` rejeita `//`, `#` e `/*` fora de docblock em `app`, `database`, `routes` e
  `tests`. `config` publicado pelo framework fica fora dessa checagem.
- Baseline legada só diminui. Projeto novo não tem baseline.

```json
{
  "scripts": {
    "comments": "! grep -rnE '^[[:space:]]*(//|#([^\\[]|$)|/\\*([^*]|$))' app database routes tests --include=*.php",
    "format": "pint --test",
    "fix": "phpcbf --standard=phpcs.xml; pint",
    "phpcs": "phpcs --standard=phpcs.xml",
    "phpstan": "phpstan analyse --no-progress --memory-limit=1G",
    "phpmd": "phpmd app,database,routes,tests ansi phpmd.xml",
    "tests": "pest --parallel",
    "coverage": "pest --coverage --min=99",
    "quality": ["@format", "@comments", "@phpcs", "@phpstan", "@phpmd", "@coverage"]
  }
}
```

```sh
composer validate --strict
composer check-platform-reqs
composer quality
```

`composer quality` roda no pre-commit e no CI. Formatter, lint, análise e testes são etapas distintas;
etapa não executada, versão não testada ou cobertura não medida é resultado não verificado, nunca aprovação.

## Fontes

- [Releases Laravel](https://laravel.com/docs/releases).
- [Pint](https://laravel.com/docs/13.x/pint).
- [Larastan](https://github.com/larastan/larastan).
- [Níveis PHPStan](https://phpstan.org/user-guide/rule-levels).
- [Pest](https://pestphp.com/docs/installation) e [testes de arquitetura](https://pestphp.com/docs/arch-testing).
