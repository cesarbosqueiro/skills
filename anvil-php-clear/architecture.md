# Arquitetura PHP clear

## Camadas

- Serviço de aplicação: orquestra um caso de uso, abre e fecha a unidade transacional e monta a resposta.
- Domínio e regras: objetos finais com invariantes, sem IO, container, superglobais ou framework.
- Repository: uma interface por agregado com as operações que o consumidor usa; adapter concreto encapsula o driver.
- Schema e configuração: arrays PHP ou JSON carregados por `Loader`, normalizados com padrões e convertidos em
  objetos por factory antes de entrar no domínio.
- Bootstrap: única camada que conhece implementações concretas e as registra no container.

Dependência aponta sempre para dentro. Superglobais e arquivos são lidos em adapters na borda.

## Contrato e implementação

Todo serviço, repository, factory, gerenciador e regra tem `NomeInterface`. Consumidor, propriedade e retorno usam
a interface. Interfaces compõem capacidades estendendo interfaces menores; a implementação compõe traits.
Value object final sem variação pode ser construído localmente, mas ainda expõe interface quando atravessa camada.

## Padrões aplicados

- Factory: `NomeFactory implements NomeFactoryInterface` com `create(...)`. Recebe dependências estáveis no
  construtor e parâmetros variáveis no `create`. Uma factory por família pode estender `AbstractNomeFactory` que
  concentra a montagem comum em método protegido.
- Builder: propriedades com valor padrão, um método fluente por atributo retornando `self` e `build()` delegando à
  factory, para que haja um único caminho de validação.
- Template method: classe abstrata define o fluxo em método `final public` ou no `setUp()` chamado pelo construtor;
  passos são `abstract protected`. Subclasses finais só preenchem passos.
- Proxy: classe final que implementa a mesma interface, recebe a instância real e delega cada método,
  alterando um único aspecto: pré-condição, ordem de execução, limite ou registro.
- Strategy em coleção: gerenciador guarda listas de `FilterInterface` ou `ValidatorInterface` por chave e aplica
  todas na ordem de registro.
- Registry: guarda instâncias recebidas por tipo; duplicata é exceção; leitura por gerador com `yield`.
- Trait: uma capacidade por trait, com estado próprio declarado nela e dependências obtidas por método abstrato.
  Trait nunca acessa propriedade da classe hospedeira que ela própria não declarou.

## Montagem

Definições de container ficam numa classe `NomeDefinition` com um único método `register`, mapeando interface para
implementação autowired em ordem alfabética. Bootstrap chama as definições; nenhuma outra camada lê o container.

```php
public function register(ContainerBuilder $builder): void
{
    $builder->addDefinitions([
        ProductFactoryInterface::class => autowire(ProductFactory::class),
        RuleRegistryInterface::class => autowire(RuleRegistry::class),
    ]);
}
```

Serviços com dependência resolvida em runtime nascem de factory injetada; o container não é passado adiante.

## Pipeline de eventos

Usar somente quando o requisito tem ciclo de vida extensível: antes, ação e depois.
`Runner` executa as fases na ordem fixa; proxies de fase (`RunnerBeforeProxy`, `RunnerAfterProxy`) compõem quais
fases rodam. Filtro e validação rodam antes de cada participante quando o payload mudou desde a última checagem.
Participantes são descobertos por convenção de nome e registrados no `Registry`; a ação principal é registrada por
último na fase de ação. Participante não desliga validação, não abre transação e não captura exceção alheia.
Payload alterado no lugar por referência é permitido somente em filtros e participantes cujo contrato diz isso;
o runner é dono do array durante a execução.

## Falhas e transação

- Uma exceção final vazia por causa, estendendo `Exception`, `RuntimeException` ou `InvalidArgumentException`
  conforme seja falha operacional ou entrada inválida. Relançamento preserva a causa em `$previous`.
- Serviço inicia a transação, executa, confirma e, em `catch (Throwable)`, desfaz, registra a mensagem traduzida
  e libera recursos em `finally`. Repository oferece `startTransaction`, `commitTransaction` e
  `rollbackTransaction` idempotentes, com estado em trait própria.
- Resposta ao chamador é montada por um gerenciador de mensagens com tipo (`TYPE_SUCCESS`, `TYPE_ERROR`); nenhum
  detalhe técnico ou stack trace vai para a mensagem pública.
- Arquivos e recursos criados antes da falha são listados e removidos no `finally`; em sucesso, são removidos só
  os substituídos.

## Evolução

Interfaces públicas, nomes de parâmetros, chaves de schema e mensagens traduzíveis fazem parte da compatibilidade.
Parâmetro novo entra no fim com valor padrão; remoção exige versão maior.
Mudança de comportamento registra ADR no projeto a partir de [assets/adr-template.md](assets/adr-template.md).
