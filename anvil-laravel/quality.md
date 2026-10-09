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

## Versões e ferramentas

Consulta oficial de 2026-09-09: Laravel 13.31.0, Pint 1.32.0, Larastan 3.11.0, PHPStan 2.2.13 e Pest 5.1.4.
Sempre reconfirmar últimas estáveis antes de iniciar projeto/migração; fixar as versões resolvidas no lockfile.
Laravel 13 exige PHP 8.3+; Pest 5 exige PHP 8.4+. Projeto novo adota PHP estável suportado por todo o conjunto.
Não instalar Pest latest em runtime incompatível; preservar alvo existente até migração explícita.
Usar Pint como único formatter de PHP do projeto, Larastan com level max e Pest com plugin Laravel compatível.
Não chamar 9/10 de máximo: usar max da versão fixada e medir o efeito de atualizar a ferramenta.

```json
{
  "preset": "laravel"
}
```

```neon
includes:
    - vendor/larastan/larastan/extension.neon
parameters:
    level: max
    paths:
        - app
        - config
        - database
        - routes
        - tests
```

Instalar squizlabs/php_codesniffer como dependência de desenvolvimento compatível com o runtime.
Copiar [assets/phpcs.xml](assets/phpcs.xml) para phpcs.xml na raiz; este ruleset complementa o Pint.

Pint não garante linha120/classe200/arquivo300/função40. PHPCS Generic.Files.LineLength usa lineLimit e
absoluteLineLimit iguais a 120, com ignoreComments=false. Não inventar opção max_line_length no Pint.
Verificador por token rejeita T_COMMENT; docblocks só quando necessários. AST mede limites e identificadores próprios.
Não habilitar regras que obriguem comentários de classe ou método redundantes.
Análise inclui testes. Baseline legada pode apenas diminuir; nenhum ignore novo para concluir uma entrega.

```sh
composer validate --strict
composer check-platform-reqs
vendor/bin/pint --test
vendor/bin/phpcs --standard=phpcs.xml app config database routes tests
vendor/bin/phpstan analyse --memory-limit=1G
vendor/bin/pest
```

Configurar verificador AST/token no projeto antes de declarar os limites estruturais aprovados.
Acrescentar verificação estrutural e suítes de integração pertinentes; não declarar execução se ferramenta faltar.
Runtime fixado no CI, bootstrap real e dependências resolvidas são necessários para validar a configuração completa.

## Fontes

- [Releases Laravel](https://laravel.com/docs/releases).
- [Pint](https://laravel.com/docs/13.x/pint).
- [Larastan](https://github.com/larastan/larastan).
- [Níveis PHPStan](https://phpstan.org/user-guide/rule-levels).
- [Instalação Pest](https://pestphp.com/docs/installation).
