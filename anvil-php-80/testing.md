# Testes PHP

Testar comportamento observável. Fakes tipados implementam a interface real e mantêm índices e estado coerentes.
Configurar cenários antes da execução; expor snapshots para asserção; não usar partial mocks ou mocks por string.
Helpers de testes são funções nomeadas em namespace de teste; não criam API global de produção.

## Casos obrigatórios conforme o contrato

- Construção válida e entrada inválida, ausente, nula ou fora do limite.
- Falha de regra, autorização, conflito concorrente e indisponibilidade de porta.
- Ausência de persistência ou publicação depois de rejeição.
- Original preservado após wither, inclusive elementos mutáveis aninhados.
- Encadeamento da causa original e tratamento do tipo correto de falha.
- Ordem, interrupção e finalização apenas quando pertencem ao contrato do componente.
- Mesmo contrato no fake e no adapter real para unicidade, ausência, conflitos e transações relevantes.

Unitários não usam rede, banco, relógio ou aleatoriedade reais. Integração usa o sistema necessário ao contrato.
Análise estática cobre testes e produção. Assertions de Pest não garantem narrowing para o PHPStan:
após verificar instância, usar `assert` apenas como auxílio no teste, nunca como validação de entrada em produção.
Testes que usam `assert` precisam de assertions ativas; a asserção principal do framework continua obrigatória.
Fixtures executáveis possuem imports, métodos e dependências completos; validar sintaxe não comprova semântica.
