## Contrato de engenharia

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos. Conflito é defeito a corrigir.
Preservar requisitos existentes; justificar decisões na descrição da mudança ou em documento externo ao código.

- Máximo de 120 caracteres por linha, contando indentação; tabulação ocupa quatro colunas.
- Arquivos de código próprios: até 300 linhas físicas, incluindo linhas vazias e docblocks.
- Classes: até 200 linhas físicas; funções, métodos e closures: até 40, incluindo assinatura e corpo.
- Até quatro parâmetros próprios, profundidade de controle até três e complexidade ciclomática até oito.
- Assinaturas impostas por API externa mantêm o contrato; extrair a implementação para unidades pequenas.
- Dividir por responsabilidade e contrato. Nunca fragmentar uma operação em helpers sem significado só para passar lint.
- Nomes descrevem conceito e ação: `invoiceTotal`, `taxAmount`, `calculateInvoiceTotal`.
- Proibir identificadores de uma letra e abreviações próprias, inclusive loops, receivers e parâmetros genéricos.
- Proibir nomes vagos como `data`, `result`, `temp`, `utils`, `helper` e métodos próprios `handle/process/execute`.
- Nomes impostos pela linguagem ou por contrato externo são preservados; variáveis locais continuam declarativas.
- Nenhum comentário explicativo, comentário inline, código comentado ou marcador de tarefa no código produzido.
- Somente docblocks necessários para tipos não expressáveis ou contrato público não expresso pela assinatura.
- Docblock não é lugar para narrar implementação, justificar supressão ou repetir nomes e tipos óbvios.
- Não inserir supressões inline. Corrigir código, configuração ou modelagem de dependência sem ocultar defeitos.
- Não escrever código incompleto. Fragmento documental deve declarar seu escopo; exemplo executável deve executar.
- Dependências de terceiros não são reformatadas. Arquivos gerados devem ter origem e exclusão explícitas no build.
- Código gerado executável também respeita nomenclatura, ausência de comentários e 120 colunas no gerador.
- Lockfiles e artefatos opacos não são código autoral sujeito a tamanho de classe/função.

## Decisão antes da implementação

1. Identificar contrato observável, entradas, invariantes, efeitos, falhas e compatibilidade exigida.
2. Começar pela função ou classe coesa mais simples que resolve o caso.
3. Criar interface quando houver fronteira de IO, variação real ou contrato consumido independentemente.
4. Aplicar Strategy para algoritmos substituíveis; Adapter para fronteiras incompatíveis; Factory para criação válida.
5. Usar Repository, Builder, eventos, pipeline ou hierarquia somente quando o requisito precisar da capacidade.
6. Invariantes ficam explícitos em estrutura; configuração representa variação real. Não prever extensões hipotéticas.
7. Separar domínio, aplicação e adapters por dependência, sem impor a mesma árvore de pastas a todos os projetos.
8. Função pura pode depender de tipos concretos estáveis. Injeção não exige interface para cada objeto.

## Contratos operacionais quando aplicáveis

- Entrada: diferenciar ausente, nulo, vazio e inválido; validar antes de converter; limitar tamanho e profundidade.
- Erro: distinguir decisão de negócio, ausência normal, conflito, falha transitória e bug de programação.
- Preservar causa para diagnóstico; código público estável e mensagem traduzível sem segredo ou detalhe interno.
- Tempo, aleatoriedade e IO entram por dependências controláveis quando afetam o contrato testado.
- Todo recurso possui dono, duração e caminho de liberação, inclusive em erro ou cancelamento.
- IO tem timeout; repetição só para falha transitória e operação idempotente, com limite e backoff com jitter.
- Não duplicar retries em camadas sem orçamento total. Cancelamento não vira sucesso silencioso.
- Escrita declara atomicidade; efeito externo obrigatório exige estratégia de entrega e deduplicação explícitas.
- Tenant e identidade vêm de contexto confiável, propagados também em tarefas e chaves de cache.
- Logs estruturados na borda, correlação e causa; nunca segredo, payload integral ou métricas de cardinalidade
  ilimitada.
- Dinheiro usa unidade monetária e escala explícitas; datas distinguem instante, data civil e fuso de apresentação.
- Mudança de API inclui nomes públicos, semântica de erro, serialização e política de compatibilidade.

## Critério de entrega

Executar formatter em modo de checagem, lint, análise e testes do contrato na plataforma declarada.
Verificar também tamanho de arquivo/classe/função e nomenclatura; formatter não comprova esses limites.
Teste cobre sucesso, rejeição, falha e efeitos que não podem ocorrer. Testar IO real em suíte própria quando necessário.
Fakes implementam contratos reais; contratos críticos são exercitados também no adapter concreto.
Ferramenta ausente, teste não executado ou etapa pulada é resultado não verificado, nunca aprovação.

## Forma da resposta

O leitor tem pouco tempo e memória de trabalho curta. Respostas, relatórios e descrições de mudança seguem estas regras:

- Primeira linha: o que mudou ou a conclusão. Segunda: a próxima ação concreta, executável em poucos minutos.
- Português do Brasil, frases curtas, uma ideia por item; nenhuma frase de abertura, recapitulação ou fechamento.
- Trabalho com mais de um passo vira lista numerada; cada passo é uma ação limitada, sem "e depois" encadeado.
- Retomar o estado em toda resposta: etapa atual de N, o que terminou e o que vem a seguir.
- Mostrar o que passou a funcionar com algo verificável: comando, rota, teste ou `arquivo:linha`.
- Listas de até cinco itens; mais itens são agrupados, com os mais relevantes primeiro.
- Estimativa de esforço em unidade concreta (minutos, horas, dias), nunca "um pouco de trabalho".
- Erro descrito por causa, local e correção, sem adjetivo. Status visível: ✅ feito, ❌ falhou, ⬜ falta fazer.
- Assunto paralelo encontrado no caminho fica para o fim, como pergunta separada.

## Toolchain atual e reproduzível

Em 2026-09-09, a consulta oficial identificou Go 1.27.1 e golangci-lint 2.13.2.
Esses números registram a consulta, não substituem a checagem da última estável em cada nova tarefa.
Projeto novo usa última estável, sem RC/nightly. Fixar a versão resolvida do toolchain e do linter no CI.
Biblioteca existente mantém mínimo contratado até migração deliberada; validar mínimo e toolchain atual adotado.
Na matriz mínima, fixar GOTOOLCHAIN na versão mínima ou usar GOTOOLCHAIN=local com esse binário.
Não permitir que download automático de toolchain transforme o teste mínimo em teste da versão atual.
Não usar golint arquivado nem configurações v1 de golangci-lint v2.

Configuração local inicial: [assets/golangci.yml](assets/golangci.yml).
Copiar o asset para .golangci.yml na raiz do projeto antes dos comandos de validação.
Ler a configuração como base completa desta skill; ajustar caminhos e versões ao projeto sem enfraquecer contratos.
As desativações de documentação automática e receiver curto evitam conflito com a política de nomes e comentários.
Não habilitar exigência de comentário de pacote, godoclint ou regra que force nome abreviado.
Docblock público indispensável pode usar comentário de bloco documental; explicação de implementação é proibida.
Preferir nomes de arquivos por plataforma a diretivas em comentário. Não introduzir cgo/go:embed silenciosamente.

Go não tem classes: aplicar 200 linhas ao tipo e métodos associados que formam uma unidade coesa.
Funlen, gocyclo e lll não comprovam todos os limites; regra AST mede arquivo, unidade, parâmetros e profundidade.
Configurar esse verificador AST no projeto antes de declarar todos os limites aprovados.
Nomes semânticos exigem revisão; verificador lexical/AST rejeita comentários não documentais e letras isoladas.
Não usar grep de comentário que confunda URLs ou strings com comentários reais.

## Validação

```sh
golangci-lint config verify
golangci-lint fmt --diff
golangci-lint run ./...
go vet ./...
go build ./...
go test -race ./...
```

Confirmar ausência de diff do formatter; não inferir sucesso apenas do exit code de uma impressão de diff.
Escolher pacotes de integração conforme o projeto; não afirmar que ./... elimina a necessidade de preparar IO real.
Verificar divergência de resultados entre mínimo suportado e toolchain atual.

## Fontes

- [Releases Go](https://go.dev/dl/).
- [Toolchains Go](https://go.dev/doc/toolchain).
- [Configuração golangci](https://golangci-lint.run/docs/configuration/file/).
- [Linters golangci](https://golangci-lint.run/docs/linters/configuration/).
