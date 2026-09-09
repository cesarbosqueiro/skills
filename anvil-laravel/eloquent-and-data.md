# Eloquent e consistência

Models são persistência: mapeamento, relações, casts e scopes. Regra de negócio vive em tipos de domínio e casos de uso.
Usar fillable explícito; não preencher tenant, owner ou permissões diretamente de payload não confiável.
Configurar detecção de lazy loading/atributo ausente em desenvolvimento e testes; decidir reação em produção.
Datas imutáveis; vocabulário fechado por enum cast; dinheiro por inteiro com escala/moeda ou decimal exato.
Tipar relações e builders com generics necessários ao Larastan. Não usar annotations para inventar atributo inexistente.

## Queries

Eager loading explícito para relações necessárias; Resource não dispara consultas escondidas.
Limitar paginação e resultados; usar chunkById/lazyById para varredura mutável, com ordem e chave estáveis.
Bindings em SQL cru; Query class quando a consulta tiver complexidade própria ou reutilização real.
Cache declara chave por tenant, validade e invalidação após commit; não misturar resultados entre identidades.

## Transações

Caso de uso define a unidade atômica e conexão usada. Escritas relacionadas usam a mesma transação/conexão.
Action que chama Action declara quem controla a transação; não presumir que nested transactions são independentes.
Proibir IO externo lento dentro da transação, salvo requisito explícito com risco e recuperação definidos fora do
código.
Deadlock pode ser repetido somente se todo o callback for seguro para repetição.
Unicidade é garantida por índice; adapter traduz violação da constraint esperada em conflito de negócio.
Não capturar qualquer QueryException como duplicata. Preservar falha operacional desconhecida.
Leitura para decidir escrita usa lock adequado ou controle otimista por versão; testar conflito no SGBD real.
AfterCommit não cria atomicidade entre banco e serviço externo. Outbox se entrega obrigatória precisar sobreviver a
crash.

## Schema e evolução

Migration usa schema builder/DB, não Model evolutivo. Nullability, default e ação de FK são decisões explícitas.
Índices atendem consultas e constraints reais; validar plano quando houver carga relevante.
Mudança incompatível usa expandir, migrar dados e contrair em etapas com versões coexistentes.
Backfill é limitado, observável e retomável; evitar lock prolongado e mudança destrutiva durante rolling deploy.
Teste de rollback existe quando rollback é suportado; não prometer reversibilidade de transformação irreversível.
