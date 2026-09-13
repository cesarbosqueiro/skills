# Estados, feedback e overlays

Todo componente que pode carregar, ficar vazio, falhar ou ter sucesso declara os estados aplicáveis; a ausência
de um desses estados é entrega incompleta, não um corte de escopo aceitável.

## Loading

Prioridade: skeleton contextual, refletindo o layout aproximado real do conteúdo final, sobre spinner genérico.
Spinner cobre operação pontual e curta (submissão de formulário, ação de linha); nunca cobre a página inteira
quando skeleton por seção é possível. Skeleton que não se parece com o conteúdo final (proporção, número de
linhas) confunde mais do que ajuda.

## Empty state

Nunca apresentar simplesmente uma caixa vazia. `EmptyState` explica três coisas: o que deveria existir ali, por
que está vazio agora, e qual é a próxima ação possível — quando existe uma. Resultado vazio por filtro ativo
(`filtered-empty`) tem mensagem diferente de ausência real de dado, com ação de limpar filtro em vez de criar
item.

## Error state

Erro informa o que falhou, o impacto, uma ação possível (retry quando aplicável) e um identificador técnico
quando útil para suporte. `"Something went wrong."` sozinho é inaceitável. Padrão mínimo: título específico do
que falhou, uma frase de causa em linguagem de usuário, ação de recuperação, e opcionalmente um identificador de
erro correlacionável com log/observabilidade.

## Feedback imediato

Toda ação do usuário responde imediatamente, mesmo que a operação real seja assíncrona: o controle muda de
estado (`loading`, texto de progresso) no instante do clique, nunca deixando a interface sem resposta perceptível
enquanto aguarda a rede. Operação de múltiplas etapas (deploy, importação, processamento) comunica a etapa atual
em vez de um spinner mudo — ver `StatusWorkflowDialog` em [component-catalog.md](component-catalog.md). Toast ou
feedback contextual confirma o resultado ao final; o usuário nunca deve precisar adivinhar se a ação foi
registrada.

## Optimistic UI

Atualização otimista só quando a reversão é segura e barata: favoritar, renomear, alternar uma configuração
pequena. Deploy, pagamento, exclusão, migração e qualquer operação destrutiva ou de efeito externo mostram o
estado de processamento real, sem antecipar sucesso. Toda atualização otimista declara o caminho de rollback, o
tratamento de conflito e a reconciliação com o estado autoritativo do servidor quando a resposta diverge.

## Progressive disclosure

Não expor toda a informação de uma entidade de uma vez. Resumo primeiro (por exemplo, nome, status e uma métrica
principal numa linha de lista); detalhe completo (instâncias, métricas, logs, histórico, variáveis, dependências)
sob demanda, ao expandir ou navegar. Isso mantém a densidade alta sem transformar a tela inicial em uma parede de
dados.

## Toasts

Toast serve para feedback transitório de uma ação já concluída; nunca carrega informação crítica que precisa
permanecer visível. Tipos: `success`, `info`, `warning`, `error`. Toast tem título, descrição, ação opcional,
fechar manual e timeout — erro crítico não desaparece sozinho rapidamente; o usuário decide quando dispensar.

## Modais e drawers

Modal é reservado para tarefas que precisam interromper o contexto atual; não é o destino padrão de qualquer
conteúdo adicional. Preferir drawer quando a informação é extensa, a inspeção é naturalmente lateral, ou o
usuário precisa comparar o conteúdo com a tela por trás. Modal declara foco inicial, contenção de foco (focus
trap), fechamento por `Escape` e clique fora quando apropriado, e retorno de foco ao elemento que o abriu — ver
[responsive-accessibility.md](responsive-accessibility.md).

Um diálogo de ação nunca abre vazio de contexto: mostra o que vai acontecer (ambiente, alvo, estratégia, aviso)
antes de qualquer confirmação. Confirmação adicional (segundo passo, digitar um nome) existe só quando o risco
real da operação justifica — não em toda ação, sob pena de a confirmação virar ruído que o usuário aprende a
clicar sem ler.

## Ação destrutiva e confirmação

Toda ação destrutiva ou irreversível declara sua consequência de forma explícita antes de executar e oferece um
caminho de recuperação quando existir (desfazer, restaurar, rollback). Ambiente ou alvo de alto risco (produção
ou equivalente) é visualmente distinguível no próprio ponto de decisão, nunca só no header da página.

## Fontes

- [WAI-ARIA — Alert Dialog](https://www.w3.org/WAI/ARIA/apg/patterns/alertdialog/).
- [WAI-ARIA — Dialog (Modal)](https://www.w3.org/WAI/ARIA/apg/patterns/dialog-modal/).
