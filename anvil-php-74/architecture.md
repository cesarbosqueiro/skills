# Arquitetura PHP

O domínio não importa HTTP, ORM, container ou framework. A camada de aplicação coordena o caso de uso.
Adapters implementam contratos das fronteiras; a montagem de objetos fica no bootstrap.
Não proibir construção local de value objects ou funções puras concretas estáveis.

## Abstrações e padrões

- Interface pequena agrupa uma capacidade coesa, não necessariamente um único método.
- Strategy só para algoritmo substituível; closure com assinatura completa resolve variação simples.
- Factory concentra construção válida; não criar fábrica para cada construtor trivial.
- Builder somente para montagem incremental realmente necessária; cada passo preserva o original quando compartilhável.
- Repository descreve consultas e escritas do consumidor; não replica genericamente uma API de banco.
- Registry guarda instâncias recebidas. Duplicata é erro; substituição exige operação explícita.
- Preferir composição. Herança existe apenas para extensão pública deliberada, com invariantes protegidos.
- Não afirmar que base abstrata com subclasses finais impede novas subclasses externas.
- Para conjunto fechado, escolher representação validada ou restrição estática suportada pela análise adotada.
- Consumidor trata todos os casos conhecidos; caso externo desconhecido é rejeitado sem executar efeitos.

## Falhas e atomicidade

Falha esperada pode ser resultado de decisão tipado. Exceção operacional tem classe específica e causa preservada.
Escolher um mecanismo por contrato; não misturar booleano, valor nulo e exceção para o mesmo significado.
Exceções próprias são finais e podem implementar interface marcadora do pacote para captura por origem.
Factory de exceção nomeia a causa; mensagem pública é chave estável, diagnóstico técnico fica na borda.
Não converter indiscriminadamente todo Throwable em sucesso substituto; bugs precisam continuar observáveis.

Caso de uso declara a unidade transacional. Retry de transação não pode repetir efeito externo irreversível.
Constraint de banco garante unicidade concorrente; adapter traduz conflito esperado sem esconder outros erros.
Entrega externa obrigatória exige registro durável e consumidor idempotente, conforme o requisito.

## Pipeline apenas quando há ciclo de vida extensível

CRUD simples não exige pipeline. Usar quando ordem fixa e múltiplos pontos de extensão forem requisitos reais.
Definir sequência e gates no orquestrador; participante não pode desativar validação ou autorização.
Separar observadores de transformadores; contexto é snapshot com ownership conhecido.
Ordenar por prioridade decrescente e, no empate, pela ordem de registro; congelar registros durante uma execução.
Interrupção controlada e falha possuem resultados distintos. Recuperação é explícita e limitada a uma tentativa.
Finalização roda uma vez no fluxo controlado, inclusive após recuperação; não prometer execução após morte do processo.
Se finalização também falhar, preservar falha primária e registrar a secundária, sem recursão no tratamento.
Finalização de tentativa não implica sucesso; evento de sucesso só nasce após confirmação da operação.
Testar ordem, empate, duplicata, interrupção, erro na recuperação, erro na finalização e efeitos proibidos.

## API e evolução

Nomes de parâmetros públicos, factories, tipos e campos serializados fazem parte da compatibilidade.
Usar DTO de transporte na borda e value object quando houver invariante; array tipado cabe para coleção ou mapa real.
Não serializar objeto de domínio automaticamente. Mapper explicita campos, versão e representação temporal/monetária.
