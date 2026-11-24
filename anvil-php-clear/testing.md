# Testes

PHPUnit 9.6, por ser a única linha estável que executa em todo o intervalo de 8.0 a 8.5.
Projeto com piso 8.2 ou maior usa a linha mais nova de PHPUnit que suporte o piso.
Configuração em [assets/phpunit.xml](assets/phpunit.xml): estrito com saída, risco, aviso e depreciação.

## Organização

- `tests/Unit` espelha `src`; `tests/Integration` cobre adapters reais; `tests/Fixture` guarda schemas e classes
  falsas carregadas por convenção.
- Classe `final class NomeTest extends TestCase`; métodos `testCenarioDescrito(): void`.
- Base compartilhada em `abstract class AbstractNomeTestCase extends TestCase` com constantes e builders de cenário.
- Estrutura Arrange, Act, Assert; uma ação por teste; asserções com `assertSame`, nunca `assertEquals` em escalar.

## Dublês

- Mock somente de interface: `$this->createMock(RuleInterface::class)`.
- Interação relevante é verificada: `expects($this->once())->method('apply')->with($product, 1000)`.
- Interação proibida também: `expects($this->never())->method('save')` após rejeição.
- Sem partial mock, mock de classe final, mock por string ou reflexão para alterar estado privado.
- Fake escrito à mão implementa a interface real quando o cenário precisa de estado coerente.

## Cenários obrigatórios conforme o contrato

- Construção válida, entrada ausente, nula, vazia, com tipo errado e fora do limite.
- Cada exceção declarada em `@throws`, com tipo e mensagem esperados.
- Rollback e ausência de persistência ou efeito depois de falha.
- Ordem de execução em pipeline, registry e coleções de filtros ou validadores; duplicata rejeitada.
- Proxy delegando cada método e alterando apenas o aspecto declarado.
- Builder e factory produzindo o mesmo objeto para a mesma entrada.

## Cobertura e execução

Cobertura de linhas mínima de 99% em `src`, medida com Xdebug ou PCOV e verificada no hook de pre-push.
Unitários não usam rede, banco, relógio ou aleatoriedade reais; integração roda em suíte própria.
Rodar a suíte em 8.0 e na maior versão suportada; resultado em uma só versão não comprova compatibilidade.
