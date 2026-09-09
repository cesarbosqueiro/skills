# Testes Go

Usar testing da biblioteca padrão. Table-driven tests quando os cenários compartilham contrato e preparação.
Nomear testContext, testCase, customerRepository e nomes de cenário legíveis; não usar letras isoladas.
Fakes tipados mantêm todos os índices observáveis após escrita e expõem snapshots independentes.
Configurar fake antes da execução; se usado concorrentemente, sincronizar todos os acessos ao estado mutável.
Mocks gerados tipados também podem falhar em compilação; preferência por fake se fundamenta no contrato comportamental.

## Cobertura

- Zero value, nil permitido/proibido, enum desconhecido, valor/ponteiro aceitos pelo contrato.
- Sucesso, ausência normal, falha operacional e rejeição de negócio sem efeitos indevidos.
- Errors.Is/As através de wrapping; cancelamento antes e durante a operação.
- Imutabilidade com slice/map/ponteiro aninhado, não somente valor escalar.
- Concorrência limitada, encerramento de canal, shutdown e ausência de goroutine abandonada.
- Retry com efeito aplicado antes da falha de confirmação e deduplicação.
- Contrato compartilhado de fake e adapter real para unicidade, transação e ausência.

Unitários não usam rede ou banco reais. Integração fica em pacote/diretório separado selecionado pelo comando de CI.
Não usar build tags em comentários para separar suítes; selecionar diretórios ou pacotes explicitamente.
Não usar Sleep para sincronização. Usar canais, WaitGroup ou synctest estável do toolchain atual.
Synctest requer Go 1.25+ para API estável; em mínimo antigo, usar sincronização explícita e relógio injetado.
Tempo virtual não elimina a necessidade de testar IO real e race detector quando aplicável.
Executar go test -race nas plataformas suportadas; plataforma incompatível precisa de job equivalente e resultado
explícito.
