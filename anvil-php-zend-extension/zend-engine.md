# Zend Engine

## Contrato por versão

Consultar zend_types.h, zend_API.h e zend_compile.h da versão mínima e máxima suportadas.
Layout interno não é ABI estável entre versões; usar macros/API apropriadas e guards PHP_VERSION_ID quando necessários.
Não inventar tipos por alias simplista entre versões; adaptar assinatura completa e compilar cada alvo.
Prefixo de módulo nos símbolos próprios; símbolos de macros Zend mantêm nomes impostos pelo engine.

## Zval e strings

ZVAL_COPY retém referência conforme API; ZVAL_COPY_VALUE não incrementa refcount e exige transferência deliberada.
Zval_ptr_dtor libera valor possuído; não destruir empréstimo como proprietário.
Usar Z_TYPE_P e macros tipadas depois de parsing; respeitar referências e separação copy-on-write quando modificar.
Zend_string usa comprimento explícito e pode conter byte nulo. Validar encoding só quando o contrato for textual.
Retorno PHP tem ownership definido; arginfo declara tipo, nulabilidade e parâmetros obrigatórios/opcionais.
Utilizar gerador de arginfo da árvore PHP-alvo quando aplicável, sem confundi-lo com stub de pacote protegido.

## Lifecycle

MINIT/MSHUTDOWN administram recursos por módulo; RINIT/RSHUTDOWN administram recursos por requisição.
Globais ZTS usam macros do engine e inicialização correta de globals; não assumir que static é isolado por thread.
Preload tem fluxo próprio por versão/SAPI; PHP 8.4 inclui startup/shutdown de requisição nesse caminho.
Não afirmar genericamente que RINIT nunca ocorre no preload; instrumentar a combinação suportada e projetar lifecycle
real.
OOM/bailout podem escapar do fluxo C normal: testar o caminho e usar mecanismos Zend de proteção/cleanup apropriados.
Não prometer que código depois de zend_error(E_ERROR) ou callback que lança sempre executará.

## Hooks

Instalar somente hook necessário; guardar anterior e delegar entradas que não pertencem ao módulo.
Definir ordem com outras extensões, reentrância e restauração no shutdown sem sobrescrever hook de terceiro instalado
depois.
Hook de execução é hot path; medir custo e verificar efeito com JIT/OPcache ligados.
Não depender de offset fixo, flag imaginária de cache ou semântica de versão não testada.
OpCache save_comments controla retenção relevante; load_comments foi removido no PHP 7.0.
Reflexão observa metadados compilados preservados; teste os metadados necessários à integração real.

## Fontes

- [Código-fonte PHP](https://github.com/php/php-src).
- [OPcache](https://www.php.net/manual/en/opcache.configuration.php).
