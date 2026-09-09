# Eventos e filas Laravel

## Escolher mecanismo

- Escrita necessária à consistência: operação síncrona na transação do caso de uso.
- Reação desacoplada a fato confirmado: evento e listener.
- Trabalho pesado ou retentável: job com contrato de repetição e timeout.
- Entrega externa obrigatória: registro outbox na transação e publicação com deduplicação.

Não instalar pipeline de formulário para CRUD. Múltiplos estágios só quando a ordem e as extensões forem requisitos.
Finalização de tentativa não dispara evento de sucesso indiscriminadamente.

## Evento

Evento de fato confirmado usa ShouldDispatchAfterCommit ou publicação central por DB::afterCommit.
AfterCommit no listener é diferente de postergar a publicação do evento inteiro.
Evento de integração carrega snapshot escalar/VO imutável, eventId, occurredAt, versão e tenant quando aplicável.
Modelo Eloquent dentro de readonly continua mutável; evento interno por referência declara essa semântica.
Decidir se consumidor usa estado no momento do fato ou recarrega estado atual. Não misturar silenciosamente.
Listener tem um efeito coeso; IO externo geralmente roda em fila. Ordem entre jobs não é garantida pelo registro.
Configurar discovery de diretórios personalizados. Verificar event:list e testar registro real.

## Job

Construtor contém dados serializáveis do comando, IDs e contexto necessário; dependências entram no handle.
Autorizar execução também fora do HTTP; recarregar entidade dentro do tenant correto.
ShouldBeUnique controla lock de despacho, não idempotência do efeito nem execução exatamente uma vez.
Usar chave estável da operação, deduplicação atômica/constraint ou idempotency key do provedor.
Definir timeout, tries, backoff com jitter, retryUntil quando útil e destino de falha definitiva.
Timeout do worker precisa ser menor que retry_after ou visibility timeout equivalente, com margem operacional.
Repetir apenas falha transitória; não repetir entrada inválida ou operação irreversível sem proteção idempotente.
Depois de efeito aplicado e antes de ACK, reentrega deve observar o mesmo resultado ou não duplicar o efeito.
Worker duradouro limpa contexto de tenant/ator e estado por job; não conservar request ou Model em singleton.

## Fontes

- [Eventos](https://laravel.com/docs/13.x/events).
- [Filas](https://laravel.com/docs/13.x/queues).
