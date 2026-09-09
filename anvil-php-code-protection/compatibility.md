# Compatibilidade da distribuição

## Reflection

Reflexão observa classe compilada e os metadados preservados pelo loader. Testar assinatura, defaults, atributos e
PHPDoc
necessários ao consumidor; não prometer que toda biblioteca baseada em reflexão lê apenas estrutura compilada.
Auditar uso de getFileName combinado com leitura/tokenização de arquivo; ciphertext não serve como fonte PHP.
Suporte a container é por versão/configuração testada, nunca por nome comercial do container.
Não resolver todos os serviços arbitrários em produção como smoke test: factories podem ter efeitos.
Teste de boot usa container isolado, serviços delimitados e fakes para efeitos externos.

## Composer

Arquivo protegido com extensão php pode funcionar com PSR-4 em runtime pelo hook do loader.
Classmap otimizado/authoritative depende de descoberta de classes no build; gerar mapa antes de cifrar ou de manifesto
confiável de classes e caminhos, validando install/dump-autoload no cenário efetivo de distribuição.
Stubs são fornecidos ao analisador/IDE por configuração separada; nunca mapear classe executável para stub vazio.
Preservar paths relativos, namespaces, nomes de arquivo e colisões entre pacotes.

## Zend e cache

Fixar matriz de PHP/ABI/SAPI/NTS/ZTS/OPcache/JIT e arquitetura de CPU.
Preload tem lifecycle dependente de versão; PHP 8.4 possui startup/shutdown de requisição nesse caminho.
Não presumir ausência universal de RINIT. Verificar necessidade de recursos e ordem real no ambiente-alvo.
Save_comments afeta retenção relevante; load_comments não existe no PHP 7.4, foi removido no PHP 7.0.
Docblocks existentes necessários ao contrato podem ser preservados; nenhum comentário de implementação é gerado.

## Fontes

- [Composer autoload](https://getcomposer.org/doc/articles/autoloader-optimization.md).
- [PHP engine](https://github.com/php/php-src).
- [OPcache](https://www.php.net/manual/en/opcache.configuration.php).
