## Contrato de engenharia

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos. Conflito é defeito a corrigir.
Preservar requisitos existentes; justificar decisões na descrição da mudança ou em documento externo ao código.

- Máximo de 120 caracteres por linha, contando indentação; tabulação ocupa quatro colunas.
- Arquivos de código próprios: até 300 linhas físicas, incluindo linhas vazias e docblocks.
- Classes: até 200 linhas físicas; funções, métodos e lambdas: até 40, incluindo assinatura e corpo.
- Até quatro parâmetros próprios, profundidade de controle até três e complexidade ciclomática até oito.
- Assinaturas impostas por API externa mantêm o contrato; extrair a implementação para unidades pequenas.
- Dividir por responsabilidade e contrato. Nunca fragmentar uma operação em helpers sem significado só para passar lint.
- Nomes descrevem conceito e ação: `kitCooldown`, `deliveryLedger`, `claimDailyReward`.
- Proibir identificadores de uma letra e abreviações próprias, inclusive loops, lambdas e parâmetros genéricos.
- Proibir nomes vagos como `data`, `result`, `temp`, `utils`, `helper`, `Manager` e métodos `handle/process/execute`.
- Nomes impostos pela linguagem, pelo Paper ou por contrato externo são preservados; locais seguem declarativos.
- Nenhum comentário explicativo, comentário inline, código comentado ou marcador de tarefa no código produzido.
- Somente Javadoc necessário para contrato público não expresso pela assinatura, como API de biblioteca interna.
- Javadoc não é lugar para narrar implementação, justificar supressão ou repetir nomes e tipos óbvios.
- Não inserir `@SuppressWarnings` nem supressão de analisador. Corrigir código, configuração ou modelagem.
- Não escrever código incompleto. Fragmento documental deve declarar seu escopo; exemplo executável deve executar.
- Dependências de terceiros não são reformatadas. Arquivos gerados têm origem e exclusão explícitas no build.
- Código gerado executável também respeita nomenclatura, ausência de comentários e 120 colunas no gerador.
- Lockfiles e artefatos opacos não são código autoral sujeito a tamanho de classe/função.
- YML de configuração é interface do administrador: nele comentário é obrigatório, conforme configuration.md.

## Decisão antes da implementação

0. Executar a triagem de triage.md: reaproveitamento, requisitos aprovados e plano.
1. Identificar contrato observável, entradas, invariantes, efeitos, falhas e compatibilidade exigida.
2. Classificar cada dado: local ao servidor, de network durável (MySQL) ou de network efêmero (Redis com TTL).
3. Começar pela classe coesa mais simples que resolve o caso.
4. Criar interface quando houver fronteira de I/O, variação real ou contrato consumido independentemente.
5. Aplicar Strategy para algoritmos substituíveis; Adapter para fronteiras incompatíveis; Factory para criação válida.
6. Usar Repository, Builder, eventos, pipeline ou hierarquia somente quando o requisito precisar da capacidade.
7. Variantes fechadas viram `sealed interface` com `record`; configuração representa variação real.
8. Separar domínio, aplicação e adapters por dependência; injeção manual por construtor, sem container de DI.

## Contratos operacionais quando aplicáveis

- Entrada: diferenciar ausente, nulo, vazio e inválido; validar antes de converter; limitar tamanho e profundidade.
- Erro: distinguir decisão de negócio, ausência normal, conflito, falha transitória e bug de programação.
- Preservar causa para diagnóstico; mensagem ao jogador vem de chave de tradução.
- Tempo, aleatoriedade, identificadores e I/O entram por dependências controláveis quando afetam o contrato testado.
- Todo recurso possui dono, duração e caminho de liberação, inclusive em erro, timeout, quit e `onDisable`.
- I/O tem timeout; repetição só para falha transitória e operação idempotente, com limite e backoff com jitter.
- Não duplicar retries em camadas sem orçamento total. Cancelamento e shutdown não viram sucesso silencioso.
- Escrita declara atomicidade; entrega de item ou valor exige registro prévio, idempotência e deduplicação.
- Identidade do jogador é o `UUID`; nome é exibição. Servidor de origem vem de `server-id` configurado.
- Logs estruturados com plugin, servidor, jogador e ação; nunca IP, senha, token ou payload integral.
- Dinheiro usa unidade inteira e escala explícitas; nunca `double` para saldo ou preço.
- Mudança de payload Redis, schema ou comando inclui versão, compatibilidade e ordem de deploy na network.

## Critério de entrega

Executar formatter em modo de checagem, Checkstyle, PMD, Error Prone com NullAway, testes e build do jar sombreado.
Verificar também tamanho de arquivo/classe/método e nomenclatura; formatter não comprova esses limites.
Teste cobre sucesso, rejeição, falha e efeitos que não podem ocorrer, inclusive dupe e troca de servidor.
I/O real de MySQL e Redis roda em suíte de integração própria com Testcontainers.
Hot path suspeito é medido com spark em servidor de teste; ganho de performance sem medição não é aprovado.
Ferramenta ausente, teste não executado ou etapa pulada é resultado não verificado, nunca aprovação.

## Forma da resposta

O leitor tem pouco tempo e memória de trabalho curta. Respostas, relatórios e descrições de mudança seguem estas regras:

- Primeira linha: o que mudou ou a conclusão. Segunda: a próxima ação concreta, executável em poucos minutos.
- Português do Brasil, frases curtas, uma ideia por item; nenhuma frase de abertura, recapitulação ou fechamento.
- Trabalho com mais de um passo vira lista numerada; cada passo é uma ação limitada, sem "e depois" encadeado.
- Retomar o estado em toda resposta: etapa atual de N, o que terminou e o que vem a seguir.
- Mostrar o que passou a funcionar com algo verificável: comando no jogo, teste, chave Redis ou `arquivo:linha`.
- Listas de até cinco itens; mais itens são agrupados, com os mais relevantes primeiro.
- Estimativa de esforço em unidade concreta (minutos, horas, dias), nunca "um pouco de trabalho".
- Erro descrito por causa, local e correção, sem adjetivo. Status visível: ✅ feito, ❌ falhou, ⬜ falta fazer.
- Assunto paralelo encontrado no caminho fica para o fim, como pergunta separada.

## Versões e ferramentas

Reconsultar as releases estáveis na execução da tarefa; números abaixo registram a consulta de 2026-10-23.
Matriz detalhada de Minecraft, Paper e APIs em [versions.md](versions.md).

- Java: compilar e rodar em JDK 25 LTS. JDK 26 e 27 são não-LTS; não são base de produção da network.
- Paper API: `io.papermc.paper:paper-api:<mc>.build.+`, nunca `<mc>.+` nem o antigo `-R0.1-SNAPSHOT`.
- Gradle 9 com Kotlin DSL, toolchain Java 25 e version catalog; plugin `com.gradleup.shadow` 9.x para o jar.
- Teste manual com `xyz.jpenilla.run-paper`, que baixa e sobe o Paper na versão declarada.
- Redis: Lettuce 7.x. Pool SQL: HikariCP 7.x com driver MariaDB ou MySQL Connector/J.
- Análise: Error Prone com NullAway em modo JSpecify, PMD 7.x e Checkstyle com o asset deste pacote.
- Testes: JUnit 6, MockBukkit no artefato da versão alvo (`mockbukkit-v<mc>`) e Testcontainers.

Dependência shaded é relocada para `com.craftwar.<plugin>.libs`; duas cópias da mesma lib sem relocação colidem.
Com o core disponível, Lettuce, HikariCP e driver JDBC não entram no plugin; ficam só no core.
Biblioteca carregada pelo `PluginLoader` usa o mirror do Paper, nunca Maven Central como CDN.

## Configuração

Copiar os assets para o projeto e ajustar nome do plugin e pacote antes dos comandos abaixo.

- [assets/build.gradle.kts](assets/build.gradle.kts): raiz do projeto; toolchain, shadow, análise e testes.
- [assets/libs.versions.toml](assets/libs.versions.toml): `gradle/`; versões consultadas em 2026-10-23.
- [assets/checkstyle.xml](assets/checkstyle.xml): `config/checkstyle/`; limites, nomes e proibição de comentário.
- [assets/plugin.yml](assets/plugin.yml): `src/main/resources/`; manifesto com `api-version` e permissões.
- [assets/config/](assets/config/): `src/main/resources/`; `config.yml`, `database.yml` e `redis.yml` comentados.

`paper-api` no catálogo é a menor versão suportada; MockBukkit e `runServer` usam a maior.
Checkstyle não mede classe de 200 linhas; arquivo de 300 e revisão cobrem esse limite.

Checkstyle não prova nomes semânticos nem coesão; essas verificações são da revisão.
Não rebaixar regra para acomodar código existente; registrar a limitação e corrigir o código.

## Validação

```sh
./gradlew spotlessCheck
./gradlew checkstyleMain checkstyleTest pmdMain
./gradlew compileJava
./gradlew test legacyCharsetTest
./gradlew integrationTest
./gradlew shadowJar
```

`compileJava` executa Error Prone e NullAway; aviso é erro e `DefaultCharset` falha o build.
`legacyCharsetTest` roda a suíte com JVM em ISO-8859-1 e prova que nenhum texto depende do charset padrão.
`integrationTest` exige Docker.
Subir o jar com `./gradlew runServer` e exercitar o fluxo no jogo antes de afirmar que funciona.
Comportamento de network exige dois servidores apontando para o mesmo MySQL e Redis; um servidor não comprova sync.

## Fontes

- [Paper project setup](https://docs.papermc.io/paper/dev/project-setup/).
- [JDK 25](https://openjdk.org/projects/jdk/25/).
- [Shadow](https://gradleup.com/shadow/).
- [NullAway](https://github.com/uber/NullAway).
- [PMD](https://pmd.github.io/).
- [MockBukkit](https://github.com/MockBukkit/MockBukkit).
