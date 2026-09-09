# Memória e buffers

## Ownership

Create/new/dup transfere posse; destroy/free consome posse; borrow não retém ponteiro depois da chamada.
Init inicializa armazenamento fornecido pelo chamador; se alocar internamente, isso precisa constar no contrato.
Cada alocação tem liberação na mesma família de allocator em todo caminho controlado, inclusive erro e cancelamento.
Destrutor aceita NULL quando declarado; isso não torna double-free válido.
Não copiar objeto proprietário por atribuição. Oferecer clone profundo ou transferência explícita quando necessário.

## Buffer

Assinatura diferencia ponteiro, capacidade alocada e comprimento usado. Nomear plaintextCapacity e ciphertextLength.
Validar tamanho fixo de chave/nonce antes de chamar biblioteca; uint8_t key[32] em parâmetro não impõe tamanho em
runtime.
Antes de somar/subtrair/multiplicar tamanhos, validar overflow/underflow e limite máximo do protocolo.
Definir se origem e destino podem se sobrepor; memcpy não aceita overlap, memmove quando o contrato o permitir.
Não somar aritmética sobre ponteiro nulo mesmo em operação de tamanho zero; tratar caso vazio explicitamente.
Não converter buffer binário em C string sem terminação/tamanho garantidos.
Realloc falível não perde ponteiro original; para segredo evitar cópia abandonada sem limpeza.

## Limpeza de segredo

Sodium_memzero ou equivalente não eliminável limpa somente região cuja capacidade foi validada.
Em AEAD combinado, ciphertext inclui tag: capacidade de plaintext pode ser ciphertextLength menos tagLength.
Nunca limpar plaintext usando comprimento de ciphertext sem provar capacidade suficiente.
Em erro, out length é zero e nenhum plaintext é publicado; limpar o armazenamento sensível realmente possuído.
Evitar cópias desnecessárias; segredo não vai para argumentos de CLI de produção, logs, core dumps ou métricas.
Mlock/guarded allocation dependem de plataforma; checar falha e definir comportamento seguro, sem promessa absoluta.
Não alterar limites globais de core dump ou memória de aplicação hospedeira sem configuração explícita do operador.

## Representação

Const impede mutação por aquele acesso, não por todos os aliases. Imutabilidade depende de ownership.
Alinhamento e aliasing são contratos; memcpy pode copiar representação, mas não torna toda representação um valor
válido.
Type-punning por union tem regras próprias em C e pode produzir trap representation; não importar proibição de C++.
Preferir parsing byte a byte ou cópia controlada para protocolo; nunca cast de buffer de rede para struct arbitrária.

## Fontes

- [Memória segura libsodium](https://doc.libsodium.org/memory_management).
- [Otimização e aliasing GCC](https://gcc.gnu.org/onlinedocs/gcc/Optimize-Options.html).
