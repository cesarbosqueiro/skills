# Feature Laravel

## Escrita HTTP

1. FormRequest normaliza somente valores com tipo esperado, autoriza pela Policy e valida a estrutura recebida.
2. Mapper de borda converte entrada validada e refinada em DTO final, sem referência a Request ou container.
3. Action final implementa `NomeActionInterface`, recebe DTO e contexto confiável, executa o caso de uso e
   retorna resultado tipado. Binding no `$bindings` do provider do módulo.
4. Controller recebe a interface da Action, converte resultado em Resource ou redirect; não decide negócio.

Normalização nunca apaga uma entrada inválida. Não converter array em string ou texto arbitrário em false.
Definir representações aceitas de booleanos; validar antes de converter. Distinguir ausente, null e false.
Rules com dependências recebem contratos por DI no método rules quando suportado; não introduzir service locator.
PHPDoc de array shape descreve validação efetiva, não autoriza cast cego de mixed para domínio.

## Autorização e tenant

FormRequest normalmente normaliza, autoriza e só então valida; não documentar equivalência com pipeline
validate→authorize.
Autorização preliminar evita trabalho caro; autorização dependente de dados refinados ocorre no caso de uso apropriado.
Policy é a fonte da decisão; todas as entradas que executam a operação precisam passar pela mesma política.
Action chamada por CLI/job recebe ator e tenant explícitos ou contexto de sistema com capacidade delimitada.
Não confiar no tenant do payload nem no simples conhecimento de um ID.
Consulta, escrita, cache, evento e chave idempotente mantêm o escopo de tenant onde o produto for multitenant.

## Domínio e aplicação

Action integrada ao Laravel pode usar transação DB e Eloquent. Regra pura recebe valores e portas necessárias.
Não forçar interface transacional/repositório para CRUD local sem necessidade de substituição ou teste puro.
Se a aplicação precisar executar sem Laravel, mover coordenação para aplicação independente e usar adapters de
framework.
DTO carrega dados do caso de uso; Factory valida invariantes; Request/mapper conhece o transporte.
Regra consultiva de validação não substitui constraint de banco nem controle concorrente na escrita.

## Respostas e organização

Resource seleciona explicitamente os campos públicos; não serializar Model inteiro por conveniência.
Erro público possui código estável, chave de tradução e correlação; detalhe interno fica em log sanitizado.
Organizar por domínio quando isso reduzir navegação, sem criar hierarquia de diretórios para feature trivial.
Providers registrados em bootstrap/providers.php; middleware e exceptions configurados em bootstrap/app.php.
Configurar descoberta de listeners para diretórios de domínio personalizados e verificar event:list.
Leitura complexa pode ganhar Query class; leitura simples não precisa de uma classe por chamada Eloquent.

## Fontes

- [Validação Laravel](https://laravel.com/docs/13.x/validation).
- [Autorização Laravel](https://laravel.com/docs/13.x/authorization).
- [Providers](https://laravel.com/docs/13.x/providers).
