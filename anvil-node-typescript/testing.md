# Testes Node.js/TypeScript

Vitest para unidade e integração, com um config por pacote e os aliases do tsconfig resolvidos pela mesma fonte.
Separar suíte de unidade, de integração com IO real e de ponta a ponta da API; o comando de cada uma é explícito.
Teste de HTTP usa injeção de requisição na instância da aplicação; não subir porta real para exercitar rota.
Não instalar framework adicional só para replicar uma asserção já coberta.

- Testar contrato observável: status, corpo, efeito persistido e mensagem publicada, não a estrutura interna.
- Cobrir sucesso, entrada inválida, ausência, conflito, falha de dependência, timeout e cancelamento.
- Erro de domínio é testado também pelo mapeamento de borda; status e corpo fazem parte do contrato público.
- Idempotência do consumidor é testada com entrega duplicada e fora de ordem; o reprocessamento não duplica efeito.
- Rejeição definitiva, nack e dead letter têm teste próprio; mensagem inválida não pode voltar à fila em laço.
- Validação de ambiente é testada com variável ausente, inválida e com default, sem depender do ambiente do host.
- Parada ordenada é testada: o sinal drena o que está em andamento e fecha recursos uma única vez.
- Segredo e payload integral não aparecem em log ou resposta de erro; asserção explícita quando o risco existe.
- Tempo, aleatoriedade e identificador entram por dependência controlada; sem espera arbitrária para sincronizar.

Fakes implementam o contrato real da porta; não mockar o parser ou o mapeamento que precisa ser validado.
Contrato de banco é exercitado no adapter concreto, em suíte de integração, com schema migrado e dados truncados entre
testes.
Suíte de integração declara o dialeto alvo e roda em cada dialeto suportado; aprovação em um não cobre o outro.
Teste de contrato de SDK externo verifica a forma da resposta consumida, para que a atualização da dependência falhe no
teste.
Typecheck roda separado dos testes. Fixture e configuração de teste respeitam o mesmo strict do código de produção.
