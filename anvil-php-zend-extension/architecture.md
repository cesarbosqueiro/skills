# Arquitetura e memória da extensão

Core C puro encapsula algoritmo. Header público é autocontido; adapter Zend conhece core e API PHP da versão-alvo.
Interface de function pointers só para fronteira substituível real; bootstrap conecta dependências.
Enum de status preserva código e causa sanitizada; adapter converte para retorno ou exceção PHP conforme contrato
público.
Toda função falível define valores de saída no erro. Create/destroy e borrow/transfer têm semântica inequívoca.
Ponteiro de buffer acompanha capacidade e comprimento; NULL com tamanho zero tem regra explícita.
Validar soma, subtração e multiplicação de tamanho; binário nunca depende de strlen sem garantia de terminação.

## Allocators

Memória por requisição normalmente usa emalloc/efree; persistente usa API persistente/allocator apropriado ao contrato.
Não misturar malloc/free, emalloc/efree ou pemalloc/pefree com flags persistentes diferentes.
Dono explícito libera em todos os caminhos controlados; cleanup lógico continua necessário mesmo com allocator Zend.
Const e readonly não eliminam aliases mutáveis; copiar dados que precisam ser snapshot independente.
Se houver material sensível, usar limpeza não eliminável no buffer possuído antes de liberar, sem tamanho extrapolado.
Não exportar segredo como string PHP sem necessidade; refcounting não oferece garantia de zeroing.

## Reentrância e processos

Callback userland pode lançar, reentrar e alterar estado. Definir o que permanece válido após o callback.
Não manter ponteiro emprestado a zval/string além da vida garantida; copiar/reter pela API correta quando necessário.
Core não muda processo global, handlers ou limites do hospedeiro sem contrato explícito.
Concorrência tem dono, limite e coleta; não acessar API Zend de thread arbitrária sem suporte estabelecido.
