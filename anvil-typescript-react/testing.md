# Testes TypeScript/React

Vitest para lógica e hooks; Testing Library para comportamento acessível; MSW para fronteira HTTP.
Playwright para contratos que precisam de browser real, incluindo navegação, foco, SSR/hydration e fluxos críticos.
Não instalar framework adicional só para replicar uma asserção já coberta.

- Testar pelo role/nome acessível e efeito observável, sem acoplar a componente privado ou árvore interna.
- Cobrir loading, sucesso, falha sanitizada, timeout e cancelamento durante operação.
- Simular resposta fora de ordem e troca de tenant; estado antigo não contamina tela/cache atuais.
- Testar rejeição do backend mesmo quando validação de UX passou.
- Cobrir dupla submissão, rollback otimista e reconciliação quando aplicáveis.
- Teclado e gestão de foco precisam de testes reais; análise automática de acessibilidade é complemento.
- Strings especiais permanecem texto; conteúdo restrito não aparece no bundle nem na resposta ao cliente.
- Estado e props originais permanecem intactos, inclusive referências aninhadas relevantes.
- Testes negativos de tipos usam fixture compilada separadamente com falha esperada, sem ts-expect-error em comentário.

Interceptar HTTP com MSW testa parsing do client real; não mockar o próprio parser que precisa ser validado.
Tempo controlado para debounce/retry; sem espera arbitrária para sincronizar. Rodar typecheck separado dos testes.
Fixtures e configurações pertencem ao tsconfig de lint/teste correto; não relaxar strict para incluir teste mal tipado.
