# Design clear em Laravel

O padrão clear vale para o código autoral da aplicação: contrato por interface, classe final, criação com regra
em factory, falha com exceção nomeada e arrays tipados. O framework mantém suas próprias convenções.
Toda regra abaixo passa pelo teste de proporcionalidade do fim deste documento.

## O que recebe contrato

| Tipo | Interface | Forma |
| --- | --- | --- |
| Action, serviço de aplicação, gateway de IO externo | Sim | `NomeAction implements NomeActionInterface` |
| Factory com regra, Repository quando existir, regra de domínio | Sim | `NomeFactory implements NomeFactoryInterface` |
| DTO, value object, enum, exceção | Não | `final readonly class`, enum backed, `final class` |
| Controller, FormRequest, Model, Policy, Resource, Job, Listener, Event | Não | Contrato do framework |
| Command, Middleware, Provider, Migration, Seeder, Factory de Model | Não | Contrato do framework |

- Consumidor, propriedade e retorno usam a interface. Controller, Job e Command recebem a interface da Action.
- Binding no provider do módulo pela propriedade `$bindings`, em ordem alfabética: interface para implementação.
- Nenhuma outra camada lê o container. Sem `app()`, `resolve()` ou Facade dentro de Action, domínio ou serviço;
  colaborador entra por construtor tipado pela interface ou pelo contrato `Illuminate\Contracts\...`.
- Facade é aceitável em rotas, migrations, providers, configuração e testes, onde o framework é a camada.

## Classes

- Toda classe concreta é `final`. Aberta só `AbstractNome`, com subclasses finais que repetem `implements`.
- Model é `final`. Herança de Model só com dois ou mais tipos reais compartilhando tabela ou comportamento.
- Colaboradores por promoção `private readonly`. Lidos direto pela propriedade; acessor só quando faz parte
  do contrato público.
- DTO e value object: `final readonly class`, sem setter, invariante validado no construtor ou na factory.
- Vocabulário fechado é enum backed com cast no Model; nunca constante solta ou string livre.

## Criação

- `new` de value object, DTO e exceção é livre. `new` de colaborador dentro de regra de negócio é proibido.
- Factory com `create(...)` somente quando a criação tem regra: validação, normalização, escolha de
  implementação ou dependência de runtime. Dependências estáveis no construtor; variáveis no `create`.
- Builder fluente com `build()` delegando à factory somente com montagem incremental real ou quatro ou mais
  atributos opcionais. Com menos, construtor com argumentos nomeados.
- Factory de Model (`database/factories`) é dado de teste; não substitui a factory de domínio.

## Falhas

- Uma exceção `final` por causa, no namespace da camada: `InvoiceAlreadyIssuedException`, nunca genérica.
- Estende `RuntimeException` para falha operacional e `InvalidArgumentException` para entrada inválida.
- Relançamento preserva a causa em `$previous`. Mensagem pública é chave de tradução; detalhe fica no log.
- Mapeamento para HTTP em `bootstrap/app.php` (`withExceptions`), não em `try/catch` no Controller.
- `@throws` declara toda exceção verificada propagada, inclusive a vinda de colaborador.

## Anatomia do arquivo

1. `<?php`, linha vazia, `declare(strict_types=1);`, linha vazia, `namespace`.
2. Imports em ordem alfabética, sem alias salvo colisão real; nunca nome totalmente qualificado no corpo.
3. Um tipo por arquivo, nome do arquivo igual ao do tipo, PSR-4.
4. Membros: constantes, propriedades com valor inicial, construtor, métodos públicos do contrato na ordem da
   interface, protegidos e privados na ordem da primeira chamada.

## Nomes e forma

- Sufixos: `Interface`, `Action`, `Factory`, `Exception`, `Trait`; prefixo `Abstract`. Variantes levam o
  conceito: `IssueInvoiceAction`, `CancelInvoiceAction`.
- Método da Action nomeia o caso de uso (`issue`, `cancel`); sem `handle`, `execute` ou `process` próprios.
  `handle` em Job, Listener e Middleware é contrato do framework e fica.
- Predicado `isX()`, `hasX()`, `canX()` retornando `bool`; escalar derivado `getX()` só em objeto de valor.
- `! $value` com espaço, comparação estrita, early return, sem `else` depois de `return` ou `throw`.
- `match` com `default` que lança exceção nomeada; `??` para padrão de opcional; cast só depois de validar.

## Tipos

- PHP 8.3+: enums, `readonly`, `never`, `#[\Override]` e constantes tipadas são permitidos.
- `mixed` não é usado em código autoral; assinatura imposta pelo framework mantém o tipo dela.
- Array público com PHPDoc genérico ou shape: `@param array{name: string, active: bool} $attributes`,
  `@return list<InvoiceData>`. Shape repetido entre camadas vira DTO.
- `validated()` do FormRequest é bruto; o mapper valida tipo campo a campo antes de montar o DTO.
- Dinheiro em inteiro na menor unidade com nome explícito (`amountInCents`); datas imutáveis com fuso.

## Proporcionalidade

Código bem arquitetado é o menor desenho que protege uma variação, fronteira ou invariante existente hoje.
Antes de criar uma abstração, responder qual requisito atual ela atende. Sem resposta, não criar.

- Proibido criar para o futuro: Repository sobre CRUD Eloquent simples, Query class para uma chamada,
  evento sem consumidor, pipeline sem fases exigidas, proxy sem aspecto alterado, hierarquia com uma filha.
- Camada que só repassa a chamada sem alterar dado, regra ou aspecto é removida.
- Factory sem regra é removida; `new` do objeto válido basta. Builder abaixo do limite vira construtor.
- Feature CRUD típica: rota, Controller, FormRequest, mapper ou DTO, Action com interface, Resource e testes.
  Arquivo além disso justifica sua existência na descrição da mudança.
- Repository, Strategy, Proxy, Registry e Template method entram com requisito citado: segunda implementação,
  consulta reutilizada, fronteira substituível, ordem ou extensão exigida.
- Na revisão, remover abstração sem requisito é melhoria válida e não quebra o padrão clear.
- Os limites de tamanho dividem por responsabilidade; nunca gerar classes ou helpers só para passar no lint.
