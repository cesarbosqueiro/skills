# Testes de plugin para network

JUnit 6 para unidade e integração. Três suítes com comando próprio: unidade, integração com I/O real e servidor real.
Não instalar framework adicional só para replicar uma asserção já coberta.

## Unidade

Domínio e casos de uso são testados sem Bukkit: records, regras, resultado tipado e decisões de conflito.
Repository, cache, lock e barramento entram por fakes que implementam a interface real.
Tempo entra por `Clock`; aleatoriedade e geração de id entram por dependência controlada.
Sem `Thread.sleep` para sincronizar; future é completado pelo fake ou aguardado com timeout curto.

## MockBukkit

Listener, comando, GUI e fluxo com scheduler usam MockBukkit no artefato da versão alvo (`mockbukkit-v<mc>`).
Cada teste sobe e derruba o servidor simulado; estado não vaza entre testes.
Classe principal do plugin não é `final`: o MockBukkit cria subclasse dela ao carregar.
MockBukkit não traz `paper-api`; o teste declara `paper-api` da mesma versão do artefato do MockBukkit.
Avançar ticks com o scheduler simulado para provar que o efeito só acontece de volta na thread dona.
Método não implementado no MockBukkit pula o teste; teste pulado não conta como aprovado.
Comportamento que o MockBukkit não simula (dialog no cliente, ViaVersion) é verificado no servidor real.

## Integração

MySQL e Redis reais com Testcontainers, nas versões de produção, schema migrado e dados limpos entre testes.
Migração testada do zero e a partir da versão anterior publicada.
Repository concreto passa pela mesma suíte de contrato que o fake.
Lock testado com dois donos concorrentes, expiração de TTL e liberação por quem não é dono.
Pub/sub testado com payload de versão desconhecida, origem própria e mensagem malformada.

## Cenários de network obrigatórios

- Dois servidores simulados (dois contextos com `server-id` diferente) resgatando o mesmo recurso ao mesmo tempo.
- Troca de servidor rápida: destino carrega antes da origem salvar; o resultado espera ou recusa, nunca usa dado velho.
- Crash entre reserva e confirmação: reserva expira e a próxima entrada não duplica.
- Redis cai no meio da operação: ação é recusada, MySQL fica consistente, reconexão invalida cache.
- MySQL fora do ar: escrita recusada, telemetria cai para console sem recursão.

## Tradução

Teste garante que toda constante de `MessageKey` existe em cada arquivo de `lang/` empacotado.
Teste garante que todo texto é MiniMessage válido e contém os placeholders documentados da chave.
Teste de load com arquivo sem chave, com chave desconhecida e com MiniMessage inválido afirma o WARN ou ERROR
esperado e o uso do texto embutido.

## Encoding

`legacyCharsetTest` repete a suíte com JVM em ISO-8859-1; texto com acento e emoji passa ida e volta sem perda.
Teste lê cada arquivo de `lang/` como bytes e falha em BOM ou byte inválido em UTF-8.

## Chat e sessão de interação

Emissor descarta a mesma chave repetida dentro da janela e aplica o limite por jogador.
Mensagem enviada com tela aberta não sai no chat; ao fechar, sai deduplicada e limitada, e a expirada não sai.
Comando com operação pendente no mesmo recurso é recusado; clique com versão de estado antiga não entrega.
Comando que abre tela com outra aberta fecha a anterior e abre a nova no tick seguinte, sem encerrar a sessão.

## Anti-dupe em GUI

Cada janela de integrity.md tem teste: drag, duplo clique, shift-click, tecla numérica, mão secundária e spam.
Teste afirma o que não pode acontecer: item fora da GUI, segunda entrega, linha extra no livro.

## Servidor real

`./gradlew runServer` sobe o Paper da versão alvo com o jar; fluxo é exercitado no jogo antes da entrega.
Feature de network é testada com dois Paper atrás de um Velocity local, compartilhando MySQL e Redis em Docker.
Medir hot path com `/spark profiler` antes e depois da mudança; anexar o link ou o resumo à entrega.

## Fontes

- [MockBukkit](https://github.com/MockBukkit/MockBukkit).
- [Testcontainers](https://java.testcontainers.org/).
- [JUnit](https://docs.junit.org/current/user-guide/).
- [run-task](https://github.com/jpenilla/run-task).
