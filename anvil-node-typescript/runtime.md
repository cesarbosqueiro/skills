# Runtime Node.js

## Boot e configuração

Ambiente é validado por schema em um módulo único e exportado já tipado; nenhum outro ponto lê `process.env`.
Variável obrigatória ausente ou inválida derruba o processo no boot, com a lista do que falhou, antes de abrir porta.
Default existe só quando há valor seguro para produção; segredo nunca tem default.
A mensagem de falha de configuração não imprime o valor recebido de credencial, token ou senha.
Fuso é definido por configuração explícita e usado em toda formatação; não depender do fuso do host.
Ordem de boot: configuração, recursos de IO, registro de rotas e consumidores, e só então aceitar tráfego.

## Sinais e parada ordenada

`SIGTERM` e `SIGINT` iniciam parada ordenada: parar de aceitar entrada, drenar em andamento, fechar recursos, sair.
Definir prazo máximo de drenagem; ao expirar, encerrar com código de erro em vez de esperar indefinidamente.
Consumidor de fila cancela a inscrição antes de fechar o canal, para não perder mensagem já entregue sem ack.
Fechar DataSource, cliente de cache e canal de broker uma única vez, com idempotência contra sinal repetido.
`uncaughtException` e `unhandledRejection` são registrados e levam o processo a encerrar; não continuar em estado
indefinido.
Código de saída distingue término normal de falha; supervisor decide reinício a partir disso.

## Concorrência e carga

Node executa a aplicação em uma thread: trabalho de CPU bloqueia o event loop e precisa de worker ou processo próprio.
Escalar por processos quando o ganho é real, com número derivado de configuração e limite da máquina, não fixo.
Worker que morre é respawnado com atraso e limite; relançar em laço apertado é indisponibilidade, não resiliência.
Processos irmãos não compartilham memória: cache, lock e contador vivem em recurso externo ou no primário.
Trabalho recorrente usa um dono único; com múltiplos processos, usar lock ou eleger o primário.
Concorrência de saída é limitada por pool explícito; `Promise.all` sobre coleção sem limite é defeito de carga.
Streams respeitam backpressure; não acumular arquivo, resultado de consulta ou payload inteiro em memória.
Pool de banco tem limite coerente com o número de processos e com o limite do servidor.
Timer de longa duração usa `unref` quando não deve manter o processo vivo, e é cancelado no shutdown.
`AbortSignal` propaga cancelamento para HTTP, banco e tarefa interna quando a operação deixa de ser necessária.

## Observabilidade

Log sai por um adapter único, com nível, instante, mensagem estável e payload estruturado.
Nível de log é configurável; log de diagnóstico de alto volume fica desligado por padrão em produção.
Log de erro preserva causa e contexto de correlação; sem segredo, payload integral e sem campo ilimitado.
`liveness` responde se o processo está vivo; `readiness` verifica dependências e controla o recebimento de tráfego.
Health check tem timeout por dependência e não transforma falha de terceiro em indisponibilidade total sem critério.
Métrica e log de borda identificam versão da aplicação, identificador da instância e tenant quando aplicável.

## Build e execução

Desenvolvimento usa loader TypeScript; produção executa artefato JavaScript gerado, nunca o loader.
Build é reprodutível a partir do lockfile e falha ao primeiro erro de typecheck; artefato quebrado não é publicado.
Artefato inclui os recursos não compilados que o runtime exige, como SQL, gatilhos e estáticos.
Imagem de produção instala apenas dependências de produção e roda com usuário sem privilégio.
Processo roda em primeiro plano, com log em stdout/stderr, e deixa reinício e supervisão para o orquestrador.
Migração é passo explícito de implantação, não efeito do boot do servidor de aplicação.
Variável de ambiente é a única fonte de configuração do container; arquivo `.env` é conveniência de desenvolvimento.
