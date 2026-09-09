# Entrevista com evidência

Começar pelo resultado desejado, pessoas atendidas e problema observável; ferramentas vêm depois das restrições.
Para cada pergunta: explicar a decisão em linguagem simples, recomendar uma opção e mostrar o principal custo.
Perguntar uma decisão por interação e aguardar resposta antes da próxima decisão dependente.
Não apresentar um formulário inteiro da matriz de decisões ao usuário de uma só vez.
Consultar fatos públicos e arquivos disponíveis; não perguntar qual é a versão atual ou algo que o repositório revela.
Se houver autorização para decidir tecnicamente, tomar a decisão, registrar motivo e continuar sem pedir aprovação
repetida.

## Ordem adaptativa

- Resultado, usuário, problema, fluxo principal, sucesso mensurável e fora de escopo.
- Termos ambíguos, invariantes, exceções, atores, tenant, fonte de verdade e permissões.
- Web/mobile, uso offline, acessibilidade, idiomas, dispositivos, SEO e canais de distribuição.
- Sensibilidade dos dados, retenção, exclusão, identidade, integrações e fronteiras de confiança.
- Volume, latência, disponibilidade, custo, equipe, prazo, deploy, operação e recuperação.
- Stack e arquitetura, persistência/ORM, contratos, observabilidade e critérios de teste.

A ordem respeita dependências: offline afeta persistência e sincronização; SEO afeta renderização; tenant afeta
autorização.
Usar contraexemplos: duas pessoas alteram o mesmo registro; sessão expira no pagamento; rede cai após confirmar uma
escrita.
Distinguir desejo, requisito, fato comprovado, hipótese, decisão aceita e questão em aberto.
Para números desconhecidos, registrar hipótese mensurável, responsável e prazo de validação; nunca inventar evidência.

## Registro progressivo

Após cada resposta, atualizar o documento correspondente; não transcrever toda a conversa como ADR.
ADRs propostos evoluem até aceitação; ADR aceito não é silenciosamente reescrito ao mudar a escolha.
Uma revisão de glossário que muda regra de negócio também exige atualizar os critérios de aceitação afetados.
Se duas fontes divergirem, registrar a divergência e buscar a fonte primária correspondente à versão efetiva.
Uma recomendação de ferramenta deve mostrar compatibilidade e adequação; popularidade sozinha não é justificativa.

## Encerramento

Apresentar resultado esperado, escopo, fluxos de falha, decisões adotadas, limitações e primeira fatia implementável.
Marcar cobertura de cada área da matriz como decidida, não aplicável com motivo ou bloqueada com responsável.
A sessão termina quando requisitos necessários e decisões bloqueadoras estão resolvidos, não quando faltam perguntas
criativas.
Se o usuário pausar, salvar estado e próxima decisão pendente sem assumir concordância.

## Origem do método

Síntese das skills grill-me e grill-with-docs inspecionadas na criação deste pacote.
A entrevista resolve uma decisão de cada vez; a documentação registra glossário e ADRs conforme o entendimento avança.
A política local exige ADRs para todas as áreas de decisão, ampliando o critério mais restrito da referência original.
O procedimento necessário está reproduzido aqui; nenhuma dessas skills precisa ser instalada ou invocada.
