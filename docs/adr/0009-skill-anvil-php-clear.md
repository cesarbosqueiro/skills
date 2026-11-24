# ADR 0009: estilo PHP por contrato com anvil-php-clear

- Estado: aceito por delegação do usuário.
- Data: 2026-11-24.
- Responsável pela implementação documental: agente nesta sessão.
- Evidência: pedido para extrair de um projeto PHP de referência apenas padrões, arquitetura e forma de escrever,
  sem citar o projeto, focado em qualidade; ajuste posterior do alvo de PHP 7.4 para PHP 8.0+.
- Escopo da decisão: organização e conteúdo deste pacote; não altera projetos existentes.

## Contexto

As skills `anvil-php*` tratam interface como ferramenta pontual. O estilo pedido é outro: toda classe concreta é
final e implementa interface própria, colaboradores são tipados pela interface e expostos por acessor de nome
curto, criação passa por factory e builder, e arrays carregam PHPDoc genérico ou shape.
O projeto de referência também tinha service locator em trait, traits que leem estado da classe hospedeira,
`@phpstan-ignore-next-line` e supressões amplas, que não atendem ao contrato de qualidade do catálogo.

## Alternativas

Estender `anvil-php-80` com uma seção de estilo misturaria duas filosofias de interface no mesmo pacote.
Copiar o projeto de referência integralmente traria os pontos fracos acima e vocabulário do domínio original.
Manter piso PHP 7.4 preservaria a sintaxe original, mas o usuário fixou o alvo em PHP 8.0+.

## Decisão

Criar `anvil-php-clear` no formato das demais: `SKILL.md` curto, `quality.md` com o contrato comum, `style.md`,
`architecture.md`, `types.md`, `testing.md` e assets copiáveis com esqueleto executável neutro (`Acme\Catalog`).
Divergências deliberadas do contrato comum: interface para todo serviço, factory, repository, gerenciador e
regra; supressão nomeada no menor elemento quando assinatura externa ou falso positivo comprovado exigem.
Melhorias sobre o projeto de referência: sem service locator, trait com estado próprio, sem `mixed`, sem
`@phpstan-ignore`, builder sem flag booleana, limite absoluto de 120 colunas e PHPStan com strict-rules.
Piso de sintaxe PHP 8.0 com promoção de construtor `private`; recursos 8.1+ proibidos até o piso subir.
PHPUnit 9.6 por ser a única linha que cobre 8.0 a 8.5; Psalm 6 com `phpVersion="8.0"`.

## Consequências

Mais arquivos por funcionalidade, em troca de contratos substituíveis e testes só com mocks de interface.
Interface por classe, ordem de membros e nome de acessores não têm sniff e dependem de revisão.
Subir o piso para 8.1+ exige revisar `types.md`, configs (`phpVersion`, `testVersion`) e a versão do PHPUnit.

## Verificação e revisão

Esqueleto em PHP 8.4 como runtime de ferramentas: PHP CS Fixer, script de comentários, phpcs, PHPCompatibility,
PHPMD, PHPStan max com strict-rules, Psalm 6 nível 1 e PHP Insights (100/87,1/100/100) aprovados.
PHPUnit 9.6: 26 testes aprovados em PHP 8.0.30 (Docker `php:8.0-cli`, PCOV, 100% de linhas), 8.4.27 e 8.5.12.
Fixtures negativas rejeitadas: sem `declare`, classe não final, `==`, `!$x`, `else` após `return`, nome
totalmente qualificado, linha de 120+, `@phpstan-ignore-next-line`, parâmetro sem tipo, comentário `//` e `#`,
variável de uma letra e construtor sem promoção. Attribute `#[...]` não é confundido com comentário.
Lacuna conhecida: `mixed` nativo passa pelo phpcs; fica na revisão manual. CaptainHook não foi executado.

## Evidências consultadas

- Projeto PHP de referência do usuário, lido nesta sessão; nenhum nome ou domínio dele entrou no pacote.
- Pacotes `anvil-php-74`, `anvil-php` e `anvil-docker-cicd` deste repositório, como referência de formato.
