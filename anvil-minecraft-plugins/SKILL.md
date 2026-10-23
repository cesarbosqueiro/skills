---
name: anvil-minecraft-plugins
description: >-
  Engenharia de plugins Paper/Purpur em Java moderno para network com Redis e MySQL; use ao criar ou revisar plugins.
---

# Plugins Minecraft para network

Escopo: plugins Paper/Purpur que rodam em vários servidores de uma network atrás de proxy, com estado compartilhado
em MySQL e sincronização por Redis. Padrão de nomes, chaves e permissões segue o prefixo da network (`craftwar`).
Não pressupor servidor isolado, Folia em produção, NMS nem framework de injeção de dependência.

## Leitura por demanda

- [quality.md](quality.md): contrato, versões, ferramentas, validação e forma da resposta.
- [triage.md](triage.md): varredura de reaproveitamento, requisitos pela caixa de diálogo e plano.
- [core.md](core.md): serviços do core da network e o que fazer enquanto ele não existe.
- [versions.md](versions.md): matriz viva de Minecraft, Paper, Java e APIs quebradas por versão.
- [java.md](java.md): Java 25 moderno, alocação, coleções, concorrência e o que não usar.
- [architecture.md](architecture.md): codebase, camadas, bootstrap, manifesto, comandos e listeners.
- [threading.md](threading.md): schedulers, I/O fora do tick, executores e shutdown.
- [network.md](network.md): topologia, Redis, troca de servidor, cache e configuração compartilhada.
- [persistence.md](persistence.md): MySQL, migrações, transações, telemetria e livro de entregas.
- [integrity.md](integrity.md): anti-dupe, validação server-side e locks distribuídos.
- [ui.md](ui.md): escolha de superfície, Dialog API e clientes antigos.
- [gui.md](gui.md): grade, navegação, item, atualização e concorrência entre GUI e comando.
- [chat.md](chat.md): formato `Plugin » texto`, cores, anti-spam e mensagens com tela aberta.
- [configuration.md](configuration.md): YMLs locais, tradução, permissões e reload.
- [encoding.md](encoding.md): UTF-8 no loader do servidor, código, build, banco e Redis.
- [testing.md](testing.md): MockBukkit, Testcontainers, contrato e cenários de rede.
- [assets/triage-template.md](assets/triage-template.md): documento de triagem do plugin.
- [assets/adr-template.md](assets/adr-template.md): registro de decisões no projeto.

Ler `quality.md` antes de produzir ou revisar código. Ler `network.md` antes de qualquer feature com estado.

## Fluxo antes de codar

Plugin novo ou feature com tabela, chave Redis, comando ou GUI começa pela triagem de [triage.md](triage.md):

1. Varrer o repositório e o core em busca do que já resolve parte do problema.
2. Fechar todos os requisitos pela caixa de diálogo (`AskUserQuestion` no Claude Code), em rodadas.
3. Gerar o documento de triagem e os ADRs; obter aprovação do usuário.
4. Implementar em fatias verticais usando o core; infraestrutura genérica nova é proposta ao core.

GUI é o default; comando puro só com confirmação explícita. Não inventar requisito de negócio.

## Regras de plugin para network

- Todo estado que o jogador percebe em mais de um servidor mora no MySQL; Redis é cache, lock e barramento.
- MySQL e Redis são obrigatórios em produção; queda em runtime degrada com aviso, nunca corrompe nem duplica.
- Nenhum I/O na thread de tick; nenhum acesso a mundo, entidade ou inventário fora da thread dona.
- Somente API pública do Paper. NMS, reflection em internals e parse de versão com prefixo `1.` são proibidos.
- Fonte de verdade de item ou valor entregue é o banco; entrega é idempotente e sobrevive a crash e rollback.
- Toda entrada do cliente é inválida até validar no servidor: slot, ação, quantidade, argumento e payload de dialog.
- Toda chave Redis, canal, tabela e permissão tem prefixo da network e nome do plugin; payload tem versão.
- Todo texto ao jogador e todo alerta de console vem de `lang/<locale>.yml` por chave; nada de texto fixo no código.
- Mensagem de chat segue `Plugin » texto` pelo emissor central; com tela aberta, o aviso espera o fechamento.
- GUI e comando passam pela mesma sessão e pelo mesmo caso de uso; operação pendente bloqueia a segunda.
- Cache por jogador tem dono, limite e limpeza no quit; troca de servidor salva antes e carrega depois do lock.
- Banco, Redis, tradução, config e telemetria vêm do core; plugin só reimplementa o que a triagem aprovou.
- Tudo é UTF-8 com charset explícito; o plugin nunca depende do charset padrão da JVM ou do host.
- Logs saem por um adapter único, em console e em telemetria no banco, assíncronos e em lote.
