# Arquitetura Node.js/TypeScript

## Módulos

Separar regra pura, coordenação e adapters conforme dependências reais. Não impor container de DI para função pura.
Domínio define entidade, invariante e erro de negócio sem conhecer Fastify, ORM, fila, filesystem ou `process.env`.
Aplicação orquestra caso de uso: valida pré-condição, chama portas, decide transação e publica efeito.
Adapter traduz protocolo em chamada de aplicação e erro de aplicação em resposta do protocolo.
Classe abstrata compartilhada só existe quando há contrato real repetido; herança não substitui composição.
Não introduzir registry, event bus ou repository genérico quando uma função e um tipo resolverem.
Import de módulo não executa IO, não abre conexão e não lê configuração; o boot é explícito e ordenado.
Efeito colateral em tempo de import impede teste isolado e inverte a ordem de inicialização sem aviso.

## Fronteira HTTP

Rota declara método, caminho, schema de entrada e schema de resposta; o controller não reinterpreta o payload cru.
Validar params, query, body e headers na borda; o tipo validado é o único que entra na aplicação.
Controller não contém regra de negócio nem monta query; ele adapta requisição, delega e escolhe status.
Status segue o significado: 200/201 sucesso, 204 sem corpo, 401 credencial, 404 ausência, 409 conflito, 422 validação.
Um único error handler traduz erro de domínio, erro do ORM e falha inesperada; nenhum catch de borda duplica esse mapa.
Resposta de erro não vaza stack, SQL, nome de coluna, caminho de arquivo nem valor de configuração.
Paginação tem contrato explícito de limite máximo, offset e total; cliente não define página ilimitada.
Agrupar rotas por recurso e versão em plugin próprio com prefixo; a versão da API é parte do contrato público.
Autorização e identidade são verificadas antes do caso de uso, por hook de borda, não dentro do serviço.
Documentação OpenAPI acompanha a rota na mesma mudança; especificação divergente é defeito.

## Mensageria e eventos

Consumidor declara fila, roteamento, prefetch e política de ack antes de processar a primeira mensagem.
Mensagem inválida vira rejeição definitiva com registro; não é devolvida à fila em loop infinito.
Falha transitória usa nack com limite e dead letter; falha permanente não ocupa a fila indefinidamente.
Handler é idempotente por chave de negócio, pois entrega ao menos uma vez é o comportamento esperado do broker.
Correlação de requisição e resposta usa identificador propagado; `replyTo` tem timeout e caminho de erro.
Publicação de efeito obrigatório acontece depois da transação confirmada, ou por outbox quando a perda é inaceitável.
Evento de banco, como `LISTEN/NOTIFY`, é adapter de entrada: reconecta, não garante ordem e não substitui fila durável.
Reconexão de broker é responsabilidade do adapter, com backoff, limite e registro; consumidor não reconecta por conta.
Serviço de domínio recebe a mensagem já validada e tipada; o roteador não repassa `unknown` adiante.

## Persistência

DataSource é único por processo, inicializado no boot e fechado no shutdown; não criar conexão por requisição.
Entidade pertence ao pacote de domínio compartilhado; adapter não redefine o mesmo mapeamento em outro lugar.
Schema muda somente por migração versionada e reversível, revisada como código; nenhuma sincronização automática.
Transação tem fronteira na aplicação, com escopo mínimo, e não envolve chamada de rede a terceiro.
Consulta de listagem tem limite, ordenação determinística e índice correspondente ao filtro exposto.
Query dinâmica usa parâmetro vinculado; concatenação de valor de usuário em SQL é defeito de segurança.
Diferença de dialeto, como Postgres e MariaDB, fica em um ponto de adaptação, não espalhada em serviços.
Subscriber e trigger são efeitos implícitos: documentar o contrato e testar a ausência do efeito quando desligado.

## Pacotes e distribuição

Pacote compartilhado exporta superfície explícita por índice; consumidor não importa caminho interno de outro pacote.
Dependência entre pacotes é acíclica; domínio comum não importa serviço de aplicação.
Tipo público acompanha a implementação exportada; alias interno não aparece na assinatura pública.
Versionar pacote publicável e declarar `files` do artefato; fonte de desenvolvimento não vai para produção.
Monorepo mantém lockfile único na raiz e uma versão resolvida por dependência compartilhada.
