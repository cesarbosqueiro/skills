# Testes C

Unitários em biblioteca C pura com framework compatível, sem runtime de framework hospedeiro.
KAT vem de vetor publicado pelo dono do algoritmo/biblioteca; round-trip sozinho não demonstra conformidade.
Fuzzing usa corpus com entradas válidas, truncadas, excessivas e adulteradas; crash vira regressão determinística.

## Contratos

- Tamanho zero, limite exato, um byte acima, truncamento e overflow de cálculo.
- Capacidade de saída menor que necessária rejeita antes de escrita; bytes guard permanecem intactos.
- Tag inválida mantém comprimento zero e não publica plaintext; testar guard depois da região de saída.
- Falha de cada alocação retorna estado definido e libera recursos já adquiridos.
- Create/destroy, clone e transferências de posse sob ASan/Valgrind.
- Toda entrada de dispatch exigida possui implementação válida; enum desconhecido é rejeitado.
- Nonces sob concorrência, reinício e rotação; teste amostral é complementar ao contrato.
- Cancelamento e shutdown aguardam threads; nenhum sleep como sincronização.
- Códigos de erro preservam causa e não expõem material sensível.

Nunca ler memória já liberada para testar zeroing; observar buffer ainda vivo ou allocator instrumentado de teste.
Timing constante não é comprovado por teste de CI ruidoso; usar revisão, primitive adequada e harness dedicado quando
útil.
Harness de fuzzing respeita status e ownership; não ignora erro e libera ponteiro não inicializado.
Scripts fornecidos são auxiliares CMake; requisito não configurado deve falhar visivelmente.
