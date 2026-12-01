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
- Não inserir supressões inline. Corrigir código, configuração ou modelagem de dependência sem ocultar defeitos.
- Não escrever código incompleto. Fragmento documental deve declarar seu escopo; exemplo executável deve executar.
- Dependências de terceiros não são reformatadas. Arquivos gerados devem ter origem e exclusão explícitas no build.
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

## Ferramentas PHP

- Formatação pelo Pint com preset `psr12`, único formatter do projeto; regras na seção Pint abaixo.
- PHPStan com `level: max`, zero ignores novos e análise de produção e testes.
- PHP_CodeSniffer com `Generic.Files.LineLength`: lineLimit=120, absoluteLineLimit=120, ignoreComments=false.
- O formatter não garante limite absoluto; executar a checagem de comprimento depois da formatação.
- Sniff baseado em tokens rejeita T_COMMENT; T_DOC_COMMENT somente nos casos permitidos por este documento.
- Regra estrutural por AST mede classes 200, funções 40, parâmetros quatro, profundidade três e complexidade oito.
- Não inventar nome de sniff ausente: registrar regra própria testada quando o pacote escolhido não fornece a checagem.
- Até essa regra estar disponível, medir e revisar explicitamente; não declarar a restrição automatizada.
- Sem baseline novo para esconder defeitos. Legado pode manter baseline congelada, identificada e decrescente.

```neon
parameters:
    level: max
    paths:
        - src
        - tests
```

```xml
<?xml version="1.0"?>
<ruleset name="ProjectLineLength">
    <arg name="tab-width" value="4"/>
    <file>src</file>
    <file>tests</file>
    <rule ref="Generic.Files.LineLength">
        <properties>
            <property name="lineLimit" value="120"/>
            <property name="absoluteLineLimit" value="120"/>
            <property name="ignoreComments" value="false"/>
        </properties>
    </rule>
</ruleset>
```

Salvar os blocos como phpstan.neon e phpcs.xml na raiz; instalar as ferramentas no ambiente compatível declarado.
Configurar `pint.json` como na seção Pint, sem regras que obriguem comentários.

Comandos locais: `vendor/bin/pint --test`, `vendor/bin/phpcs --standard=phpcs.xml`,
`vendor/bin/phpstan analyse` e o runner da suíte fixado no projeto. Diretórios seguem o layout real.
Executar lint sintático com o PHP-alvo; não atribuir compatibilidade somente a config.platform.
Separar o runtime PHP 7.4 do runtime moderno de PHPStan/formatters quando as ferramentas exigirem isso.
No PHPStan configurar `phpVersion: 70400` e dependências analisadas do projeto-alvo.
Fixar plataforma Composer em PHP 7.4; escolher Pest/PHPUnit que realmente execute nessa versão.
Não atualizar dependências para requisito posterior sem mudança explícita de alvo.

## Pint

Pint é o único formatter. Consulta de 2026-12-01: Pint 1.32.3, que exige PHP 8.3+ no runtime de ferramentas.
Com alvo PHP 7.4, rodar Pint no runtime de ferramentas e o lint sintático no PHP-alvo.
Preset `per` é proibido: ele adiciona vírgula final em lista de parâmetros, sintaxe de PHP 8.0.

```json
{
  "preset": "psr12",
  "rules": {
    "declare_strict_types": true,
    "no_unused_imports": true,
    "ordered_imports": {"sort_algorithm": "alpha"},
    "strict_comparison": true,
    "strict_param": true
  }
}
```

Toda tarefa declara o regime na primeira resposta.

- Projeto novo, estrito: `pint.json` acima na raiz, nenhuma regra relaxada; `laravel/pint` em `require-dev` com
  versão no lockfile; `pint --test` no repositório inteiro no pre-commit e no CI, e arquivo listado reprova.
  `exclude` só para gerado ou terceiro, com origem identificada. Ao corrigir, `phpcbf` antes e `pint` por último.
- Projeto em andamento, tolerante: com Pint, seguir o `pint.json` existente e formatar o arquivo tocado. Com outro
  formatter, mantê-lo dentro de feature ou bugfix, sem reformatar em massa.
- Adotar Pint é mudança dedicada `style: adotar pint`, só com formatação, com hash em `.git-blame-ignore-revs`.
  Até lá, `pint --test --diff=main` verifica só o que mudou desde a branch base.
- Relevar só quando não houver ação possível no escopo, dizendo qual regra, por quê e qual mudança a resolveria.
  Nenhum formatter executado é resultado não verificado, nunca aprovação.
