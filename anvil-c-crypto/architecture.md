# Módulos C

API pública em header autocontido, compilável isoladamente; detalhes ficam no arquivo de implementação.
Domínio puro não inclui headers de IO. Adapter inclui o header do contrato que implementa; C exige declaração do tipo.
Composition root liga dependências; vtable pequena só para implementação intercambiável necessária.
Estado de vtable possui dono e destrutor quando alocado. Não copiar struct proprietária como se fosse valor
independente.
Struct opaca protege invariantes; struct de valor público documenta validade do zero e regras de cópia.

## Retorno e saída

Enum de status nomeado, zero para sucesso; não misturar códigos mágicos, errno e estado global como sinais paralelos.
Contrato falível define estado de todos os out parameters no erro: ponteiro NULL, comprimento zero ou original
preservado.
Não retornar sucesso com ponteiro inválido. Definir permissões de NULL quando comprimento é zero.
Erro estruturado preserva código e contexto sanitizado; mensagem não é discriminador de fluxo.
Falha de autenticação não revela byte divergente, material de chave ou plaintext parcial.
Cleanup preserva causa primária. Não abortar o processo por erro esperado de biblioteca.

## Dispatch e evolução

Enum não valida inteiro externo: converter somente após checagem de faixa/vocabulário.
Array declarado com COUNT já possui esse tamanho, mesmo com inicializador ausente; sizeof não prova cobertura.
Gerar enum e tabela da mesma lista declarativa quando necessário, ou testar toda entrada e rejeitar ponteiro NULL.
Switch conhecido tem casos explícitos; default rejeita dado desconhecido. Não usar assert para validar entrada hostil.
ABI pública registra tamanhos, alinhamento, ownership e versão. Não serializar memória bruta de struct.
Formato binário define endianness, campos, limites, cobertura de autenticação e compatibilidade independentemente da
ABI.

## Concorrência

Thread possui dono e ponto de coleta. Mutex protege estado nomeado; operações bloqueantes têm saída e prazo definidos.
Fila e número de workers são limitados. Cancelamento declara destino de trabalho pendente e efeitos já confirmados.
Callback de usuário não roda sob lock sem justificativa de protocolo; definir reentrância e evitar deadlock.
Não usar global mutável para contexto de operação; contexto explícito por chamada ou objeto com lifecycle definido.
