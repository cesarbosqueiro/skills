---
name: anvil-project-discovery
description: >-
  Definir projetos novos por entrevista crítica, pesquisa documental, glossário e ADRs antes de implementar.
---

# Descoberta de projeto e decisões documentadas


Use para transformar uma ideia em contrato implementável ou testar decisões de um projeto ainda indefinido.
A entrega é a definição do projeto; implementar o produto exige que esse trabalho também tenha sido solicitado.
Este pacote incorpora entrevista crítica e documentação progressiva; não depende de outras skills.

## Fluxo

1. Ler [quality.md](quality.md), o brief disponível, ADRs existentes e [interview.md](interview.md).
2. Investigar fatos no ambiente e nas fontes oficiais antes de perguntar ao usuário.
3. Identificar a decisão bloqueadora mais importante; perguntar uma coisa por vez, com recomendação justificada.
4. Registrar resposta, cenário de aceitação e implicação imediatamente; atualizar glossário e ADR pertinente.
5. Percorrer [decisions.md](decisions.md) sem repetir perguntas já respondidas ou decisões delegadas.
6. Entregar brief, glossário, ADRs, riscos e plano por fatias verificáveis, com pendências visíveis.
7. Antes da implementação, confirmar o entendimento se ainda não houver aceitação ou delegação suficiente na sessão.

Não aceitar resposta vaga como requisito testável. Explorar contrapexemplo concreto sem transformar a entrevista em
disputa.
Não instalar stack, criar aplicação ou contratar serviços enquanto o pedido for apenas descoberta.
Pesquisa e documentação continuam durante a entrevista; não é preciso esperar o fim para escrever os documentos.

## Entrega

Usar [assets/project-brief.md](assets/project-brief.md) e [assets/adr-template.md](assets/adr-template.md).
Criar CONTEXT.md como glossário de termos de negócio, com definição, exemplo e termo ambíguo a evitar.
Manter especificação, decisões técnicas e perguntas em documentos próprios, fora do glossário.
Nenhuma decisão bloqueadora pode ficar implícita ou ser marcada aceita porque o usuário não respondeu.
