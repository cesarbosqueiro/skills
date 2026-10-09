---
name: anvil-reverse-engineering
description: >-
  Engenharia reversa com REA (rea-agents) em binários nativos, .NET, Electron/JavaScript, APK, pacotes, firmware e
  sites; use para explicar uma funcionalidade sem o código-fonte, comparar versões ou guiar uma reconstrução.
---

# Engenharia reversa com REA

$ARGUMENTS

Use quando a resposta depende de artefato distribuído (binário, pacote, ASAR, APK, assembly, firmware) ou de
observação passiva de uma aplicação em execução, e não do código-fonte disponível.
Não usar para analisar um repositório com fonte completa: aí valem as ferramentas normais de código.
Pacote independente: substitui a skill `reverse-engineer-anything` que o `npx rea-agents setup` instala.

## Fluxo

1. Ler [quality.md](quality.md). Confirmar o alvo e que a análise é autorizada; sem alvo, perguntar qual.
2. Verificar se as ferramentas MCP `rea` estão na sessão. Ausentes: seguir [setup.md](setup.md) e parar até o
   reinício do agente. Presentes: não rodar doctor nem setup.
3. Transformar o pedido em checklist de perguntas, cada uma com a evidência que a responde.
4. Escolher a primeira ferramenta pelo tipo de alvo em [routing.md](routing.md).
5. Investigar resumo primeiro e registrar cada conclusão conforme [evidence.md](evidence.md).
6. Preencher [assets/re-report.md](assets/re-report.md) e salvar em `reviews/re-<ALVO>.md` quando o pedido
   envolver mais de uma pergunta; pergunta única responde só no chat.
7. Fechar a sessão nativa com `close_binary` e responder conforme [quality.md](quality.md#forma).

## Saídas

- Explicação do mecanismo, com cada conclusão ligada a Evidence IDs.
- Separação explícita entre observado, inferido e desconhecido.
- Checklist final: cada pergunta marcada respondida, parcial ou em aberto.
- Quando pedido, implementação própria no projeto do usuário, separando o observado da decisão de design.

Não alterar configuração de agentes sem plano revisado e aprovação explícita.
Não executar o alvo (captura de processo, LLDB) sem pedido explícito; análise estática é o padrão.
